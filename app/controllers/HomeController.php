<?php

class HomeController extends Controller
{
    public function index()
    {
        $packageModel = new Package();

        // Paquetes destacados
        $featuredPackages = $packageModel->getFeatured(6);

        // Destinos
        $destinations = $this->getDestinations();

        $heroPhotos = $this->getHeroPhotos();

        // Enviar datos a la vista con metadatos SEO
        $this->view('home/index', [
            'title'            => 'FunTrek RD | Tours, Excursiones y Transfers en Punta Cana y RD',
            'metaDescription'  => 'Descubre República Dominicana con FunTrek RD. Paquetes vacacionales todo incluido, excursiones inolvidables y traslados privados en Punta Cana. ¡Reserva hoy!',
            'canonicalUrl'     => APP_URL . '/',
            'ogTitle'          => 'FunTrek RD | Tours, Excursiones y Transfers en Punta Cana y RD',
            'ogDescription'    => 'Descubre República Dominicana con FunTrek RD. Paquetes vacacionales todo incluido, excursiones inolvidables y traslados privados en Punta Cana.',
            'ogImage'          => APP_URL . '/assets/images/logo-mini1.png',
            'featuredPackages' => $featuredPackages,
            'destinations'     => $destinations,
            'heroPhotos'       => $heroPhotos,
        ]);
    }

    /**
     * Fotos del hero desde public/assets/uploads/fotos (solo subir archivos a esa carpeta).
     */
    private function getHeroPhotos(): array
    {
        $dir = APP_ROOT . '/public/assets/uploads/fotos';
        $urls = [];

        if (is_dir($dir)) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            foreach (scandir($dir) ?: [] as $file) {
                if ($file === '.' || $file === '..' || $file === '.gitkeep') {
                    continue;
                }
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed, true)) {
                    continue;
                }
                $urls[] = APP_URL . '/assets/uploads/fotos/' . rawurlencode($file);
            }
            sort($urls, SORT_STRING);
        }

        if ($urls === []) {
            $urls[] = APP_URL . '/assets/images/portada-rio.webp';
        }

        return $urls;
    }

    /* =====================================================
       PREPARAR DESTINOS PARA LA VISTA
    ===================================================== */
    private function getDestinations()
    {
        $packageModel = new Package();
        $rows = $packageModel->getDestinations();

        $destinations = [];

        foreach ($rows as $row) {
            $name = trim((string)($row['location'] ?? ''));
            if ($name === '') {
                continue;
            }

            $image = !empty($row['image'])
                ? APP_URL . '/assets/uploads/packages/' . $row['image']
                : APP_URL . '/assets/images/logo-mini1.png';

            $destinations[] = [
                'name'  => $name,
                'image' => $image,
                'count' => (int)($row['count'] ?? 0)
            ];
        }

        return $destinations;
    }

    protected function translate($key, $default = '')
    {
        return Translator::getInstance()->get($key, $default);
    }
}
