<?php
if (!class_exists('Cart')) {
    require_once APP_ROOT . '/app/core/Cart.php';
}
$navCartCount = Cart::count();
$navLinks = [
    '' => 'Inicio',
    'paquetes' => 'Tours',
    'excursiones' => 'Excursiones',
    'transfers' => 'Transfers',
    'brokers' => 'Brokers',
    'contacto' => 'Contacto',
];
$navUrl = $_GET['url'] ?? 'home';
$navParts = explode('/', trim(is_string($navUrl) ? $navUrl : '', '/'), 2);
$navSection = strtolower($navParts[0]);
$navSubpage = $navParts[1] ?? '';
$navSection = match ($navSection) {
    'home' => '',
    'packages' => 'paquetes',
    'excursions' => 'excursiones',
    'contact' => 'contacto',
    'cart' => 'carrito',
    default => $navSection,
};
$navCurrent = $navSubpage === '' || $navSubpage === 'index' ? 'page' : 'location';
?>
<nav class="navbar navbar-expand-xl navbar-modern fixed-top" aria-label="Navegación principal">
    <div class="container-fluid px-6">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold d-flex align-items-center text-white" href="<?= APP_URL ?>/">
            <img src="<?= APP_URL ?>/assets/images/logo-mini1.png" alt="FunTrek RD - Agencia de Viajes y Tours en República Dominicana" class="navbar-logo me-8">
            <!-- <i class="fas fa-plane-departure me-6 text-warning"></i>

            &nbsp;<span class="text-warning"></span> -->

        </a>

        <!-- TOGGLE MOBILE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav nav-link-group ms-xl-auto">
                <?php foreach ($navLinks as $navPath => $navLabel): ?>
                    <li class="nav-item">
                        <a class="nav-link nav-link-modern" href="<?= APP_URL ?>/<?= $navPath ?>"
                            <?php if ($navSection === $navPath): ?>aria-current="<?= $navCurrent ?>"<?php endif; ?>>
                            <?= $navLabel ?>
                        </a>
                    </li>
                <?php endforeach; ?>

                <li class="nav-item">
                    <a class="nav-link nav-link-modern nav-cart-link" href="<?= APP_URL ?>/carrito"
                        <?php if ($navSection === 'carrito'): ?>aria-current="<?= $navCurrent ?>"<?php endif; ?>>
                        <i class="fas fa-shopping-basket" aria-hidden="true"></i> Carrito
                        <?php if ($navCartCount > 0): ?>
                            <span class="nav-cart-badge"><?= (int) $navCartCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <!-- USUARIO -->
                <?php if (!empty($_SESSION['logged_in'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle nav-link-modern" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fas fa-user-circle" aria-hidden="true"></i>
                            <span class="nav-account-name"><?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                            <?php if (!empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                <li>
                                    <a class="dropdown-item" href="<?= APP_URL ?>/admin/dashboard">
                                        <i class="fas fa-gauge-high me-2"></i>
                                        Panel de administración
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= APP_URL ?>/admin/quotations">
                                        <i class="fas fa-file-invoice-dollar me-2"></i>
                                        Cotizaciones
                                    </a>
                                </li>
                            <?php else: ?>
                                <li>
                                    <a class="dropdown-item" href="<?= APP_URL ?>/dashboard">
                                        <i class="fas fa-gauge me-2"></i>
                                        Mi cuenta
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger" href="<?= APP_URL ?>/auth/logout">
                                    <i class="fas fa-right-from-bracket me-2"></i>
                                    Cerrar sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link nav-link-modern" href="<?= APP_URL ?>/auth/login"
                            <?php if ($navSection === 'auth' && $navSubpage === 'login'): ?>aria-current="page"<?php endif; ?>>
                            <i class="fas fa-user" aria-hidden="true"></i>
                            Iniciar sesión
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- CAMBIO DE IDIOMA -->
            <div class="nav-language dropdown">
                <a class="btn btn-cta px-4 dropdown-toggle notranslate" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false" id="current_language_display">
                    <i class="fas fa-globe me-2"></i> ES
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item fw-semibold" href="javascript:void(0);" onclick="changeLanguage('es')">Español</a></li>
                    <li><a class="dropdown-item fw-semibold" href="javascript:void(0);" onclick="changeLanguage('en')">English</a></li>
                    <li><a class="dropdown-item fw-semibold" href="javascript:void(0);" onclick="changeLanguage('fr')">Français</a></li>
                    <li><a class="dropdown-item fw-semibold" href="javascript:void(0);" onclick="changeLanguage('pt')">Português</a></li>
                    <li><a class="dropdown-item fw-semibold" href="javascript:void(0);" onclick="changeLanguage('de')">Deutsch</a></li>
                    <li><a class="dropdown-item fw-semibold" href="javascript:void(0);" onclick="changeLanguage('it')">Italiano</a></li>
                </ul>
            </div>
            <script>
                function changeLanguage(langCode) {
                    var source = 'es';
                    var host = location.hostname;
                    var value = '/' + source + '/' + langCode;
                    var expire = 'expires=Thu, 01 Jan 1970 00:00:00 GMT';

                    document.cookie = 'googtrans=;path=/;' + expire;
                    document.cookie = 'googtrans=;path=/;domain=' + host + ';' + expire;
                    document.cookie = 'googtrans=;path=/;domain=.' + host + ';' + expire;

                    if (langCode !== source) {
                        document.cookie = 'googtrans=' + value + ';path=/';
                        document.cookie = 'googtrans=' + value + ';path=/;domain=' + host;
                        document.cookie = 'googtrans=' + value + ';path=/;domain=.' + host;
                    }

                    var selectField = document.querySelector('#google_translate_element select');
                    if (selectField) {
                        selectField.value = langCode;
                        selectField.dispatchEvent(new Event('change'));
                    }

                    location.reload();
                }

                document.addEventListener('DOMContentLoaded', function () {
                    var match = document.cookie.match(/(?:^|;\s*)googtrans=\/es\/([a-z]{2})/);
                    var code = (match && match[1]) ? match[1] : 'es';
                    var label = document.getElementById('current_language_display');
                    if (label) {
                        label.innerHTML = '<i class="fas fa-globe me-2"></i> ' + code.toUpperCase();
                    }
                });
            </script>

        </div>
    </div>
</nav>
