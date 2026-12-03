<?php

class CartController extends Controller
{
    protected $bookingModel;

    public function __construct()
    {
        parent::__construct();
        $this->bookingModel = new Booking();
    }

    public function index()
    {
        $items = Cart::getItems();
        $this->view('cart/index', [
            'title' => 'Tu carrito | FunTrek RD',
            'items' => $items,
            'total' => Cart::total(),
            'userData' => [
                'name'  => $_SESSION['user_name'] ?? '',
                'email' => $_SESSION['user_email'] ?? '',
                'phone' => '',
            ],
        ]);
    }

    /**
     * GET /carrito/add/{type}/{id}
     */
    public function add($type, $itemId)
    {
        $item = $this->getItemDetails($type, (int) $itemId);
        if (!$item || (isset($item['active']) && (int) $item['active'] === 0)) {
            $_SESSION['error'] = 'Servicio no disponible.';
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }

        $price = (float)(($item['discount_price'] ?? 0) > 0 ? $item['discount_price'] : $item['price']);

        Cart::add([
            'item_type'  => $type,
            'item_id'    => (int) $itemId,
            'name'       => $item['name'] ?? 'Servicio',
            'unit_price' => $price,
            'price_type' => $item['price_type'] ?? ($type === 'transfer' ? 'paquete' : 'persona'),
            'image'      => $this->itemImagePath($type, $item),
            'adults'     => max(1, (int)($_GET['adults'] ?? 1)),
            'children'   => max(0, (int)($_GET['children'] ?? 0)),
        ]);

        $_SESSION['cart_toast'] = [
            'message' => 'Agregado al carrito. Puedes seguir explorando.',
            'count'   => Cart::count(),
        ];

        $back = $_SERVER['HTTP_REFERER'] ?? '';
        $refHost = $back !== '' ? (parse_url($back, PHP_URL_HOST) ?: '') : '';
        $appHost = parse_url(APP_URL, PHP_URL_HOST) ?: ($_SERVER['HTTP_HOST'] ?? '');

        if ($back === '' || str_contains($back, '/carrito') || ($refHost !== '' && $refHost !== $appHost)) {
            $back = APP_URL . '/paquetes';
        }

        header('Location: ' . $back);
        exit;
    }

    public function remove($cartKey)
    {
        Cart::remove($cartKey);
        $_SESSION['success'] = 'Producto eliminado del carrito.';
        $this->redirect('/carrito');
    }

    public function process()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/carrito');
        }

        $items = Cart::getItems();
        if ($items === []) {
            $_SESSION['error'] = 'Tu carrito está vacío.';
            $this->redirect('/carrito');
        }

        $required = ['name', 'email', 'phone', 'travel_date'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error'] = 'Completa todos los campos obligatorios.';
                $this->redirect('/carrito');
            }
        }

        $phone = trim($_POST['phone']);
        if (!preg_match('/^[\d\+\-\s\(\)]{7,20}$/', $phone)) {
            $_SESSION['error'] = 'Teléfono inválido.';
            $this->redirect('/carrito');
        }

        $paymentMethod = in_array($_POST['payment_method'] ?? '', ['paypal', 'cash'], true)
            ? $_POST['payment_method']
            : 'paypal';

        $bookingIds = [];
        $grandTotal = 0.0;

        foreach ($items as $cartKey => $line) {
            $adults = max(1, (int)($line['adults'] ?? 1));
            $children = max(0, (int)($line['children'] ?? 0));
            $live = $this->getItemDetails($line['item_type'], (int)$line['item_id']);
            if (!$live) {
                continue;
            }

            $priceType = $live['price_type'] ?? 'persona';
            $unit = (float)(($live['discount_price'] ?? 0) > 0 ? $live['discount_price'] : $live['price']);
            if ($priceType === 'paquete') {
                $lineTotal = $unit;
            } else {
                $lineTotal = ($unit * $adults) + ($unit * 0.5 * $children);
            }

            $bookingData = [
                'customer_name'    => trim($_POST['name']),
                'customer_email'   => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                'customer_phone'   => preg_replace('/\s+/', ' ', $phone),
                'travel_date'      => $_POST['travel_date'],
                'adults'           => $adults,
                'children'         => $children,
                'special_requests' => trim($_POST['requests'] ?? ''),
                'item_type'        => $line['item_type'],
                'item_id'          => (int) $line['item_id'],
                'total_price'      => $lineTotal,
                'status'           => 'pending',
                'payment_status'   => 'pending',
                'payment_method'   => $paymentMethod,
            ];

            $bookingId = $this->bookingModel->create($bookingData);
            if ($bookingId) {
                $bookingIds[] = (int) $bookingId;
                $grandTotal += $lineTotal;
                if (defined('SEND_EMAILS') && SEND_EMAILS) {
                    $this->sendNewBookingEmail($bookingId);
                }
            }
        }

        if ($bookingIds === []) {
            $_SESSION['error'] = 'No se pudieron crear las reservas. Intenta de nuevo.';
            $this->redirect('/carrito');
        }

        Cart::clear();
        $_SESSION['cart_checkout_ids'] = $bookingIds;
        $_SESSION['guest_booking_id'] = $bookingIds[0];

        if ($paymentMethod === 'cash') {
            $this->redirect('/carrito/success?method=cash');
        }

        $this->redirectToPayPal($bookingIds[0], $grandTotal, trim($_POST['name']), $bookingIds);
    }

    public function success()
    {
        $ids = $_SESSION['cart_checkout_ids'] ?? [];
        if ($ids === [] && !empty($_SESSION['guest_booking_id'])) {
            $ids = [(int) $_SESSION['guest_booking_id']];
        }

        if ($ids === []) {
            $this->redirect('/');
        }

        $bookings = [];
        foreach ($ids as $id) {
            $booking = $this->bookingModel->findById($id);
            if ($booking) {
                $bookings[] = $booking;
            }
        }

        if ($bookings === []) {
            $this->redirect('/');
        }

        $this->view('cart/success', [
            'bookings' => $bookings,
            'payment_method' => $bookings[0]['payment_method'] ?? 'cash',
        ]);
    }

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

    private function itemImagePath(string $type, array $item): ?string
    {
        if (empty($item['image'])) {
            return null;
        }
        $folder = match ($type) {
            'package' => 'packages',
            'excursion' => 'excursions',
            'transfer' => 'transfers',
            default => 'packages',
        };
        return APP_URL . '/assets/uploads/' . $folder . '/' . $item['image'];
    }

    private function redirectToPayPal($primaryBookingId, $amount, $customerName, array $allIds)
    {
        $params = [
            'cmd'           => '_xclick',
            'business'      => 'JNM7JT8TTJGWA',
            'item_name'     => 'Reservas FunTrek RD (' . count($allIds) . ')',
            'amount'        => number_format($amount, 2, '.', ''),
            'currency_code' => 'USD',
            'return'        => APP_URL . '/carrito/success?method=paypal',
            'cancel_return' => APP_URL . '/carrito',
            'custom'        => implode(',', $allIds),
            'no_shipping'   => 1,
        ];

        header('Location: https://www.paypal.com/cgi-bin/webscr?' . http_build_query($params));
        exit;
    }

    private function sendNewBookingEmail($bookingId): void
    {
        try {
            require_once APP_ROOT . '/app/core/Email.php';
            $emailService = new Email();
            $booking = $this->bookingModel->findById($bookingId);
            if ($booking) {
                $emailService->sendNewBookingNotification($booking);
            }
        } catch (Exception $e) {
            error_log('[CartController] Email: ' . $e->getMessage());
        }
    }
}
