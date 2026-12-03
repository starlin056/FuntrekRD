<?php

class PaquetesController
{
    private $packageModel;

    public function __construct()
    {
        $this->packageModel = new Package();
    }

    public function index()
    {
        // Obtener paquetes activos y destacados
        $packages = $this->packageModel->findAll(['active' => 1], 'featured DESC, created_at DESC');

        // Decodificar campos JSON para la vista
        foreach ($packages as &$package) {
            $package['includes'] = json_decode($package['includes'] ?? '[]', true) ?: [];
            $package['gallery']  = json_decode($package['gallery']  ?? '[]', true) ?: [];
        }

        $data = [
            'title'           => 'Paquetes de Viaje Todo Incluido en República Dominicana | FunTrek RD',
            'metaDescription' => 'Explora los mejores paquetes turísticos en Punta Cana y República Dominicana. Experiencias todo incluido, hoteles seleccionados y soporte 24/7. Cotiza tu viaje.',
            'canonicalUrl'    => APP_URL . '/paquetes',
            'ogTitle'         => 'Paquetes de Viaje Todo Incluido en República Dominicana | FunTrek RD',
            'ogDescription'   => 'Explora los mejores paquetes turísticos en Punta Cana y República Dominicana. Experiencias todo incluido con la garantía de FunTrek RD.',
            'ogImage'         => !empty($packages[0]['image']) ? APP_URL . '/assets/uploads/packages/' . $packages[0]['image'] : APP_URL . '/assets/images/logo-mini1.png',
            'packages'        => $packages
        ];

        $this->view('packages/index', $data);
    }

    public function detalle($identifier = null)
    {
        if (!$identifier) {
            $this->redirect('/paquetes');
        }

        // Buscar paquete por slug o por ID
        $package = $this->packageModel->findBySlugOrId($identifier);

        if (!$package) {
            http_response_code(404);
            $this->view('packages/not_found', [
                'title'           => 'Paquete no encontrado | FunTrek RD',
                'metaDescription' => 'El paquete que buscas no está disponible o ha cambiado de enlace.',
                'canonicalUrl'    => APP_URL . '/paquetes'
            ]);
            return;
        }

        // Decodificar campos JSON
        $package['includes']     = json_decode($package['includes']     ?? '[]', true) ?: [];
        $package['requirements'] = json_decode($package['requirements'] ?? '[]', true) ?: [];
        $package['gallery']      = json_decode($package['gallery']      ?? '[]', true) ?: [];

        // Obtener paquetes relacionados
        $relatedPackages = $this->packageModel->getRelated($package['category'] ?? 'playa', $package['id'], 3);
        if (!is_array($relatedPackages)) {
            $relatedPackages = [];
        }
        foreach ($relatedPackages as &$rel) {
            $rel['gallery'] = json_decode($rel['gallery'] ?? '[]', true) ?: [];
        }
        unset($rel);

        // Previsualización y descripción SEO
        $plainDesc = !empty($package['short_description'])
            ? strip_tags($package['short_description'])
            : strip_tags($package['description'] ?? '');
        $seoDesc = mb_substr($plainDesc, 0, 155, 'UTF-8');
        if (mb_strlen($plainDesc, 'UTF-8') > 155) {
            $seoDesc .= '...';
        }
        if (empty($seoDesc)) {
            $seoDesc = "Reserva el paquete {$package['name']} en " . (!empty($package['location']) ? $package['location'] : 'Punta Cana') . " con FunTrek RD. Experiencias todo incluido.";
        }

        $canonicalUrl = APP_URL . '/paquetes/' . (!empty($package['slug']) ? $package['slug'] : $package['id']);
        $mainImage = !empty($package['image'])
            ? APP_URL . '/assets/uploads/packages/' . $package['image']
            : (!empty($package['gallery'][0]) ? APP_URL . '/assets/uploads/packages/' . $package['gallery'][0] : APP_URL . '/assets/images/logo-mini1.png');

        $data = [
            'title'           => "{$package['name']} en " . (!empty($package['location']) ? $package['location'] : 'República Dominicana') . " | FunTrek RD",
            'metaDescription' => $seoDesc,
            'canonicalUrl'    => $canonicalUrl,
            'ogTitle'         => "{$package['name']} | FunTrek RD",
            'ogDescription'   => $seoDesc,
            'ogImage'         => $mainImage,
            'package'         => $package,
            'relatedPackages' => $relatedPackages
        ];

        $this->view('packages/detail', $data);
    }

    public function ver($identifier = null)
    {
        return $this->detalle($identifier);
    }

    protected function redirect($url)
    {
        header("Location: " . APP_URL . $url);
        exit;
    }

    protected function view($view, $data = [])
    {
        extract($data);
        $viewPath = APP_ROOT . '/app/views/' . $view . '.php';

        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("Vista no encontrada: " . $viewPath);
        }
    }


    protected function translate($key, $default = '')
    {
        return Translator::getInstance()->get($key, $default);
    }
}
