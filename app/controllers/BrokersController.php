<?php

class BrokersController
{
    public function index()
    {
        $this->view('brokers/index', [
            'title'           => 'Inversión Inmobiliaria y Bienes Raíces en República Dominicana | FunTrek RD',
            'metaDescription' => 'Asesoría profesional para adquirir propiedades e invertir en bienes raíces en Punta Cana y República Dominicana siendo extranjero. Rentabilidad, seguridad jurídica y confianza.',
            'canonicalUrl'    => APP_URL . '/brokers',
            'ogTitle'         => 'Inversión Inmobiliaria y Bienes Raíces en República Dominicana | FunTrek RD',
            'ogDescription'   => 'Asesoría profesional para adquirir propiedades e invertir en bienes raíces en Punta Cana y República Dominicana siendo extranjero.',
            'ogImage'         => APP_URL . '/assets/images/logo-mini1.png',
        ]);
    }

    protected function view($view, $data = [])
    {
        extract($data);
        $viewPath = APP_ROOT . '/app/views/' . $view . '.php';

        require_once APP_ROOT . '/app/views/layouts/header.php';
        require_once APP_ROOT . '/app/views/layouts/navigation.php';

        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "<h1>Vista no encontrada: {$view}</h1>";
        }

        require_once APP_ROOT . '/app/views/layouts/footer.php';
    }
}
