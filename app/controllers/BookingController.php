<?php

class BookingController extends Controller
{
    protected $bookingModel;

    public function __construct()
    {
        parent::__construct();
        $this->bookingModel = new Booking();
    }

    public function index()
    {
        $this->redirect('/');
    }

    /* =====================================================
       MOSTRAR FORMULARIO DE RESERVA
    ===================================================== */
    public function create($type, $itemId)
    {
        $item = $this->getItemDetails($type, $itemId);
        if (!$item) {
            $_SESSION['error'] = 'Servicio no encontrado.';
            $this->redirect('/');
        }

        $userData = [
            'name'  => $_SESSION['user_name']  ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'phone' => ''
        ];

        $this->view('booking/create', [
            'title'    => 'Continuar — ' . htmlspecialchars($item['name']),
            'item'     => $item,
            'type'     => $type,
            'userData' => $userData,
            'adults'   => (int)($_GET['adults'] ?? 1),
            'children' => (int)($_GET['children'] ?? 0)
        ]);
    }

    /* =====================================================
       PROCESAR LA RESERVA (POST)
    ===================================================== */
    public function process()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }

        // ✅ VALIDAR CAMPOS OBLIGATORIOS (incluye phone ahora)
        $required = ['name', 'email', 'phone', 'travel_date', 'item_type', 'item_id', 'total_price'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error'] = 'Por favor complete todos los campos obligatorios.';
                $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
            }
        }

        // ✅ VALIDAR FORMATO DE TELÉFONO (opcional pero recomendado)
        $phone = trim($_POST['phone']);
        // Permite: números, +, -, espacios, paréntesis. Mínimo 7 caracteres, máximo 20
        if (!preg_match('/^[\d\+\-\s\(\)]{7,20}$/', $phone)) {
            $_SESSION['error'] = 'Por favor ingresa un número de teléfono válido (ej: +1 829 555 1234).';
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }

        // Leer método de pago del POST (cash | paypal)
        $paymentMethod = in_array($_POST['payment_method'] ?? '', ['paypal', 'cash'])
            ? $_POST['payment_method']
            : 'paypal';

        // Fetch item to recalculate price for security
        $item = $this->getItemDetails($_POST['item_type'], (int)$_POST['item_id']);
        if (!$item) {
            $_SESSION['error'] = 'Servicio no encontrado.';
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }

        // Price calculation logic
        $priceType = $item['price_type'] ?? 'persona';
        $itemPrice = (float)($item['discount_price'] ?: $item['price']);
        
        $adults = max(1, (int)($_POST['adults'] ?? 1));
        $children = max(0, (int)($_POST['children'] ?? 0));
        
        if ($priceType === 'paquete') {
            $totalPrice = $itemPrice;
        } else {
            // Logic: Adults pay full price, children pay 50%
            $totalPrice = ($itemPrice * $adults) + ($itemPrice * 0.5 * $children);
        }

        // Construir datos de la reserva
        $bookingData = [
            'customer_name'    => trim($_POST['name']),
            'customer_email'   => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
            // ✅ SANITIZAR TELÉFONO: eliminar espacios múltiples, mantener formato legible
            'customer_phone'   => preg_replace('/\s+/', ' ', $phone),
            'travel_date'      => $_POST['travel_date'],
            'adults'           => $adults,
            'children'         => $children,
            'special_requests' => trim($_POST['requests'] ?? ''),
            'item_type'        => $_POST['item_type'],
            'item_id'          => (int)$_POST['item_id'],
            'total_price'      => $totalPrice, // Use backend-calculated price
            'status'           => 'pending',
            'payment_status'   => 'pending',
            'payment_method'   => $paymentMethod
        ];

        $bookingId = $this->bookingModel->create($bookingData);
        if (!$bookingId) {
            $_SESSION['error'] = 'Error al procesar la reserva. Intente nuevamente.';
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }

        $_SESSION['guest_booking_id'] = (int) $bookingId;

        // Enviar notificación por email (sin bloquear el flujo si falla)
        if (defined('SEND_EMAILS') && SEND_EMAILS) {
            $this->sendNewBookingEmail($bookingId);
        }

        // Redirigir según método de pago
        if ($paymentMethod === 'cash') {
            $this->redirect("/reserva/success/{$bookingId}?method=cash");
        }

        $this->redirectToPayPal(
            $bookingId,
            $bookingData['total_price'],
            $bookingData['customer_name']
        );
    }

    /* =====================================================
       PÁGINA DE CONFIRMACIÓN / ÉXITO
    ===================================================== */
    public function success($bookingId)
    {
        $booking = $this->bookingModel->findById($bookingId);

        if (!$booking || !$this->canViewBooking($booking, (int) $bookingId)) {
            $_SESSION['error'] = 'Acceso no autorizado.';
            $this->redirect('/');
        }

        $this->view('booking/success', ['booking' => $booking]);
    }

    /* =====================================================
       CANCELACIÓN DESDE PAYPAL
    ===================================================== */
    public function cancel($bookingId)
    {
        $booking = $this->bookingModel->findById($bookingId);
        if (!$booking || !$this->canViewBooking($booking, (int) $bookingId)) {
            $_SESSION['error'] = 'Acceso no autorizado.';
            $this->redirect('/');
        }

        $this->view('booking/cancel', ['booking' => $booking]);
    }

    /* =====================================================
       MÉTODOS PRIVADOS AUXILIARES
    ===================================================== */

    private function getItemDetails($type, $id)
    {
        switch ($type) {
            case 'package':
                return (new Package())->findById($id);
            case 'excursion':
                return (new Excursion())->findById($id);
            case 'transfer':
                return (new Transfer())->findById($id);
            default:
                return null;
        }
    }

    private function redirectToPayPal($bookingId, $amount, $customerName)
    {
        $params = [
            'cmd'           => '_xclick',
            'business'      => 'JNM7JT8TTJGWA',
            'item_name'     => 'Reserva #' . $bookingId . ' - FUNTREK RD',
            'amount'        => number_format($amount, 2, '.', ''),
            'currency_code' => 'USD',
            'return'        => APP_URL . "/reserva/success/{$bookingId}?method=paypal",
            'cancel_return' => APP_URL . "/reserva/cancel/{$bookingId}",
            'custom'        => $bookingId,
            'no_shipping'   => 1
        ];

        header('Location: https://www.paypal.com/cgi-bin/webscr?' . http_build_query($params));
        exit;
    }

    private function sendNewBookingEmail($bookingId)
    {
        try {
            require_once APP_ROOT . '/app/core/Email.php';
            $emailService = new Email();
            $booking      = $this->bookingModel->findById($bookingId);
            if ($booking) {
                $emailService->sendNewBookingNotification($booking);
            }
        } catch (Exception $e) {
            error_log('[BookingController] Email nueva reserva: ' . $e->getMessage());
        }
    }

    private function canViewBooking(array $booking, int $bookingId): bool
    {
        if (!empty($_SESSION['logged_in']) && !empty($_SESSION['user_email'])
            && $booking['customer_email'] === $_SESSION['user_email']) {
            return true;
        }

        if (!empty($_SESSION['guest_booking_id']) && (int) $_SESSION['guest_booking_id'] === $bookingId) {
            return true;
        }

        return false;
    }

    /* =====================================================
       HELPERS HEREDADOS DEL CONTROLLER BASE
    ===================================================== */

    protected function redirect($url)
    {
        if (strpos($url, 'http') !== 0 && strpos($url, APP_URL) === false) {
            $url = APP_URL . $url;
        }
        header('Location: ' . $url);
        exit;
    }

    protected function translate($key, $default = '')
    {
        return Translator::getInstance()->get($key, $default);
    }
}
