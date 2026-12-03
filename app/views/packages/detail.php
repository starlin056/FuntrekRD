<?php
$customCss = ['modules/public-packages.css'];
include APP_ROOT . '/app/views/layouts/header.php';
include APP_ROOT . '/app/views/layouts/navigation.php';

$appUrl = defined('APP_URL') ? APP_URL : '';

// Funciones auxiliares de categoría
if (!function_exists('pkgCatColor')) {
    function pkgCatColor(string $cat): string {
        $map = [
            'playa' => '#00B4D8',
            'aventura' => '#e74c3c',
            'romantico' => '#e84393',
            'familiar' => '#F9C74F',
            'luxury' => '#b8860b',
            'cultural' => '#9b59b6',
            'gastronomico' => '#e67e22',
        ];
        return $map[strtolower(trim($cat))] ?? '#0077B6';
    }
}

if (!function_exists('pkgCatIcon')) {
    function pkgCatIcon(string $cat): string {
        $map = [
            'playa' => 'fa-umbrella-beach',
            'aventura' => 'fa-mountain',
            'romantico' => 'fa-heart',
            'familiar' => 'fa-users',
            'luxury' => 'fa-gem',
            'cultural' => 'fa-landmark',
            'gastronomico' => 'fa-utensils',
        ];
        return $map[strtolower(trim($cat))] ?? 'fa-compass';
    }
}

// Preparación de galería
$gallery = [];
if (!empty($package['image'])) {
    $gallery[] = (strpos($package['image'], 'http') === 0) ? $package['image'] : $appUrl . '/assets/uploads/packages/' . $package['image'];
}
if (!empty($package['gallery']) && is_array($package['gallery'])) {
    foreach ($package['gallery'] as $img) {
        if (!empty($img)) {
            $url = (strpos($img, 'http') === 0) ? $img : $appUrl . '/assets/uploads/packages/' . $img;
            if (!in_array($url, $gallery)) {
                $gallery[] = $url;
            }
        }
    }
}
if (empty($gallery)) {
    $gallery[] = 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80';
}

$mainImage = $gallery[0];
$catColor = pkgCatColor($package['category'] ?? '');
$catIcon  = pkgCatIcon($package['category'] ?? '');

$hasDiscount = !empty($package['discount_price']) && $package['discount_price'] < $package['price'];
$currentPrice = $hasDiscount ? (float)$package['discount_price'] : (float)$package['price'];
$oldPrice = (float)$package['price'];
$discountPercent = $hasDiscount && $oldPrice > 0 ? round((1 - $currentPrice / $oldPrice) * 100) : 0;

$whatsappMessage = "Hola FunTrek RD, deseo más información sobre el paquete: " . $package['name'] . " (ID: #" . $package['id'] . ")";
$whatsappUrl = "https://wa.me/18494570890?text=" . urlencode($whatsappMessage);
?>

<!-- Schema.org JSON-LD para Google Rich Results -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": <?= json_encode($package['name']) ?>,
  "image": <?= json_encode($gallery) ?>,
  "description": <?= json_encode($metaDescription ?? ($package['short_description'] ?? '')) ?>,
  "offers": {
    "@type": "Offer",
    "url": <?= json_encode($canonicalUrl ?? ($appUrl . '/paquetes/' . ($package['slug'] ?? $package['id']))) ?>,
    "priceCurrency": "USD",
    "price": <?= json_encode((string)$currentPrice) ?>,
    "availability": "https://schema.org/InStock",
    "seller": {
      "@type": "TravelAgency",
      "name": "FunTrek RD",
      "url": "https://funtrekrd.com"
    }
  }
}
</script>

<main class="pkg-detail-page py-5 bg-light" style="margin-top: 70px;">
    <div class="container py-3">

        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-transparent p-0 mb-2">
                <li class="breadcrumb-item"><a href="<?= $appUrl ?>/" class="text-decoration-none text-muted"><i class="fas fa-home me-1"></i>Inicio</a></li>
                <li class="breadcrumb-item"><a href="<?= $appUrl ?>/paquetes" class="text-decoration-none text-muted">Paquetes</a></li>
                <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page"><?= htmlspecialchars($package['name']) ?></li>
            </ol>
        </nav>

        <!-- Cabecera del Paquete -->
        <div class="row align-items-center mb-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                    <span class="badge rounded-pill px-3 py-2 text-white" style="background-color: <?= $catColor ?>;">
                        <i class="fas <?= $catIcon ?> me-1"></i><?= htmlspecialchars(ucfirst($package['category'] ?? 'General')) ?>
                    </span>
                    <?php if ($hasDiscount): ?>
                        <span class="badge bg-danger rounded-pill px-3 py-2">-<?= $discountPercent ?>% Descuento</span>
                    <?php endif; ?>
                    <?php if (!empty($package['featured'])): ?>
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2"><i class="fas fa-crown me-1"></i>Destacado</span>
                    <?php endif; ?>
                    <?php if (!empty($package['location'])): ?>
                        <span class="text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i><?= htmlspecialchars($package['location']) ?></span>
                    <?php endif; ?>
                </div>
                <h1 class="h2 fw-bold text-dark mb-2"><?= htmlspecialchars($package['name']) ?></h1>
                <?php if (!empty($package['short_description'])): ?>
                    <p class="lead text-muted mb-0 fs-6"><?= htmlspecialchars($package['short_description']) ?></p>
                <?php endif; ?>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="d-inline-block text-start text-lg-end">
                    <span class="text-muted small d-block">Precio desde</span>
                    <div class="d-flex align-items-baseline gap-2 justify-content-lg-end">
                        <?php if ($hasDiscount): ?>
                            <span class="text-decoration-line-through text-muted fs-5">$<?= number_format($oldPrice, 0) ?></span>
                        <?php endif; ?>
                        <span class="h2 fw-bold text-primary mb-0" style="color: #0077B6 !important;">
                            $<?= number_format($currentPrice, 0) ?>
                        </span>
                        <span class="text-muted small">USD <?= (trim(strtolower($package['price_type'] ?? '')) === 'paquete' ? '/ paquete' : '/ persona') ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Columna Principal: Galería, Descripción, Inclusiones -->
            <div class="col-lg-8">

                <!-- Galería / Imagen Destacada -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <?php if (count($gallery) > 1): ?>
                        <div id="packageCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <?php foreach ($gallery as $idx => $img): ?>
                                    <button type="button" data-bs-target="#packageCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
                                <?php endforeach; ?>
                            </div>
                            <div class="carousel-inner" style="max-height: 480px;">
                                <?php foreach ($gallery as $idx => $img): ?>
                                    <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                                        <img src="<?= htmlspecialchars($img) ?>" class="d-block w-100" style="height: 480px; object-fit: cover;" alt="<?= htmlspecialchars($package['name']) ?> - Imagen <?= $idx + 1 ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#packageCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Anterior</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#packageCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Siguiente</span>
                            </button>
                        </div>
                    <?php else: ?>
                        <img src="<?= htmlspecialchars($mainImage) ?>" class="w-100" style="height: 450px; object-fit: cover;" alt="<?= htmlspecialchars($package['name']) ?>">
                    <?php endif; ?>
                </div>

                <!-- Ficha Rápida de Atributos -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h2 class="h5 fw-bold mb-3 text-dark"><i class="fas fa-clipboard-list text-primary me-2"></i>Detalles del viaje</h2>
                    <div class="row g-3 text-center">
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light border">
                                <i class="fas fa-clock text-primary fs-4 mb-2"></i>
                                <div class="small text-muted">Duración</div>
                                <div class="fw-bold text-dark"><?= (int)$package['days'] ?> días / <?= (int)$package['nights'] ?> noches</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light border">
                                <i class="fas fa-users text-primary fs-4 mb-2"></i>
                                <div class="small text-muted">Capacidad</div>
                                <div class="fw-bold text-dark"><?= !empty($package['max_people']) ? 'Máx. ' . $package['max_people'] . ' pers.' : 'Flexible' ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light border">
                                <i class="fas fa-hotel text-primary fs-4 mb-2"></i>
                                <div class="small text-muted">Alojamiento</div>
                                <div class="fw-bold text-dark"><?= !empty($package['hotel_category']) ? htmlspecialchars($package['hotel_category']) : 'Todo Incluido' ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light border">
                                <i class="fas fa-map-marked-alt text-primary fs-4 mb-2"></i>
                                <div class="small text-muted">Destino</div>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($package['location'] ?? 'Rep. Dominicana') ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Descripción Completa -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h2 class="h5 fw-bold mb-3 text-dark"><i class="fas fa-info-circle text-primary me-2"></i>Descripción del paquete</h2>
                    <div class="text-muted lh-lg">
                        <?= nl2br(htmlspecialchars($package['description'] ?? 'Experiencia única con FunTrek RD.')) ?>
                    </div>
                </div>

                <!-- Qué incluye y requerimientos -->
                <div class="row g-4 mb-4">
                    <?php if (!empty($package['includes'])): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                                <h2 class="h5 fw-bold mb-3 text-success"><i class="fas fa-check-circle me-2"></i>Qué incluye este paquete</h2>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($package['includes'] as $inc): ?>
                                        <li class="d-flex align-items-start mb-2 text-muted">
                                            <i class="fas fa-check text-success mt-1 me-2 flex-shrink-0"></i>
                                            <span><?= htmlspecialchars(is_array($inc) ? ($inc['title'] ?? '') : $inc) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($package['requirements'])): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                                <h2 class="h5 fw-bold mb-3 text-warning"><i class="fas fa-exclamation-circle me-2"></i>Requisitos y recomendaciones</h2>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($package['requirements'] as $req): ?>
                                        <li class="d-flex align-items-start mb-2 text-muted">
                                            <i class="fas fa-chevron-right text-warning mt-1 me-2 flex-shrink-0"></i>
                                            <span><?= htmlspecialchars(is_array($req) ? ($req['title'] ?? '') : $req) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Columna Lateral: Tarjeta Flotante de Reserva y Contacto -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top bg-white" style="top: 100px; z-index: 10;">
                    <div class="d-flex justify-content-between align-items-baseline mb-3 pb-3 border-bottom">
                        <div>
                            <span class="text-muted small d-block">Precio Final</span>
                            <div class="h3 fw-bold text-primary mb-0" style="color: #0077B6 !important;">
                                $<?= number_format($currentPrice, 0) ?> <span class="fs-6 fw-normal text-muted">USD</span>
                            </div>
                        </div>
                        <?php if ($hasDiscount): ?>
                            <span class="badge bg-danger rounded-pill px-3 py-2">-<?= $discountPercent ?>% OFF</span>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2 text-muted small">
                            <i class="fas fa-shield-alt text-success me-2"></i> Reserva directa 100% segura
                        </div>
                        <div class="d-flex align-items-center mb-2 text-muted small">
                            <i class="fas fa-headset text-info me-2"></i> Soporte y atención 24/7 en español
                        </div>
                        <div class="d-flex align-items-center text-muted small">
                            <i class="fas fa-calendar-check text-warning me-2"></i> Confirmación rápida de fechas
                        </div>
                    </div>

                    <!-- Botón de Reserva -->
                    <a href="<?= $appUrl ?>/carrito/add/package/<?= (int)$package['id'] ?>" class="btn btn-primary btn-lg w-100 rounded-pill mb-2 fw-bold py-3 shadow-sm" style="background: #0077B6; border-color: #0077B6;">
                        <i class="fas fa-cart-plus me-2"></i>Añadir al carrito
                    </a>
                    <a href="<?= $appUrl ?>/carrito" class="btn btn-outline-primary btn-lg w-100 rounded-pill mb-3 fw-bold py-3">
                        <i class="fas fa-arrow-right me-2"></i>Continuar
                    </a>

                    <!-- Botón de WhatsApp -->
                    <a href="<?= $whatsappUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg w-100 rounded-pill fw-bold py-3 shadow-sm" style="background: #25D366; border-color: #25D366;">
                        <i class="fab fa-whatsapp me-2"></i>Consultar por WhatsApp
                    </a>

                    <div class="text-center mt-3">
                        <small class="text-muted">¿Preguntas sobre este itinerario? Escríbenos y te asesoramos sin costo.</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paquetes Relacionados -->
        <?php if (!empty($relatedPackages)): ?>
            <div class="mt-5 pt-4 border-top">
                <h2 class="h4 fw-bold text-dark mb-4"><i class="fas fa-suitcase-rolling text-primary me-2"></i>Otros paquetes que te pueden interesar</h2>
                <div class="row g-4">
                    <?php foreach ($relatedPackages as $relPkg):
                        $relImg = !empty($relPkg['image']) ? $appUrl . '/assets/uploads/packages/' . $relPkg['image'] : (!empty($relPkg['gallery'][0]) ? $appUrl . '/assets/uploads/packages/' . $relPkg['gallery'][0] : 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=600&q=80');
                        $relLink = $appUrl . '/paquetes/' . (!empty($relPkg['slug']) ? $relPkg['slug'] : $relPkg['id']);
                        $relPrice = !empty($relPkg['discount_price']) && $relPkg['discount_price'] < $relPkg['price'] ? $relPkg['discount_price'] : $relPkg['price'];
                    ?>
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                <a href="<?= $relLink ?>">
                                    <img src="<?= htmlspecialchars($relImg) ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= htmlspecialchars($relPkg['name']) ?>">
                                </a>
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="text-muted small mb-1"><i class="fas fa-map-marker-alt text-danger me-1"></i><?= htmlspecialchars($relPkg['location'] ?? 'RD') ?></div>
                                    <h3 class="h6 fw-bold mb-2">
                                        <a href="<?= $relLink ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($relPkg['name']) ?></a>
                                    </h3>
                                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                        <div>
                                            <span class="small text-muted">Desde</span>
                                            <div class="fw-bold text-primary">$<?= number_format((float)$relPrice, 0) ?> USD</div>
                                        </div>
                                        <a href="<?= $relLink ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            Ver detalle
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
