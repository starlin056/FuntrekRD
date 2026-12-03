<?php

class TransfersController
{
    protected $transferModel;

    public function __construct()
    {
        $this->transferModel = new Transfer();
    }

    /**
     * Vista pública de transfers (cliente)
     * URL: /transfers
     */
    public function index()
    {
        $transfers = $this->transferModel->getAllActive();

        if (!is_array($transfers)) {
            $transfers = [];
        }

        // Normalizar datos para que el buscador JS funcione correctamente
        foreach ($transfers as &$tr) {
            $tr['from_location'] = $tr['from_location'] ?? '';
            $tr['to_location']   = $tr['to_location']   ?? '';
            $tr['vehicle_type']  = $tr['vehicle_type']  ?? 'Privado';
            $tr['max_passengers'] = (int)($tr['max_passengers'] ?? 0);
            $tr['price']         = (float)($tr['price'] ?? 0);
            $tr['active']        = (int)($tr['active'] ?? 1);
        }
        unset($tr);

        $this->view('transfers/index', [
            'transfers'       => $transfers,
            'title'           => 'Transfers y Traslados Privados en Punta Cana y Aeropuertos RD | FunTrek RD',
            'metaDescription' => 'Servicio de transporte privado y traslados seguros desde y hacia el Aeropuerto de Punta Cana (PUJ) y Santo Domingo (SDQ). Vehículos cómodos y chóferes puntuales.',
            'canonicalUrl'    => APP_URL . '/transfers',
            'ogTitle'         => 'Transfers y Traslados Privados en Punta Cana y Aeropuertos RD | FunTrek RD',
            'ogDescription'   => 'Transporte privado puntual y seguro en Punta Cana y principales aeropuertos de República Dominicana.',
            'ogImage'         => APP_URL . '/assets/images/logo-mini1.png',
        ]);
    }

    /**
     * Vista detalle de un transfer (opcional para reservas)
     * URL: /transfers/show/{id}
     */
    public function show($id)
    {
        $transfer = $this->transferModel->findById((int)$id);

        if (!$transfer || !$transfer['active']) {
            $this->redirect('/');
        }

        $this->view('transfers/show', [
            'transfer' => $transfer
        ]);
    }

    /* =========================
       HELPERS
    ========================== */

    protected function view($view, $data = [])
    {
        extract($data);
        require APP_ROOT . "/app/views/{$view}.php";
    }

    protected function redirect($url)
    {
        header("Location: " . APP_URL . $url);
        exit;
    }

    protected function translate($key, $default = '')
    {
        return Translator::getInstance()->get($key, $default);
    }
}
