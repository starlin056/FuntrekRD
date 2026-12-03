<?php
if (!class_exists('Cart')) {
    require_once APP_ROOT . '/app/core/Cart.php';
}
$footerCartCount = Cart::count();
$cartToast = $_SESSION['cart_toast'] ?? null;
if ($cartToast) {
    unset($_SESSION['cart_toast']);
}
?>
<?php if ($cartToast): ?>
    <div id="cart-toast" class="cart-toast" role="status" aria-live="polite">
        <i class="fas fa-check-circle text-success mt-1"></i>
        <div>
            <strong><?= htmlspecialchars($cartToast['message'] ?? 'Agregado al carrito.', ENT_QUOTES, 'UTF-8') ?></strong>
            <p>Tienes <?= (int)($cartToast['count'] ?? $footerCartCount) ?> artículo(s) en el carrito.</p>
            <div class="cart-toast-actions">
                <a href="<?= APP_URL ?>/carrito" class="cart-toast-go">Ver carrito</a>
                <button type="button" class="cart-toast-dismiss border-0" id="cartToastDismiss">Seguir explorando</button>
            </div>
        </div>
    </div>
<?php endif; ?>

<footer class="footer-modern text-white pt-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-2 text-center text-lg-start">
                <a href="https://www.tripadvisor.com/Profile/funtrekrd" target="_blank" class="tripadvisor-footer-large" title="Visit us on TripAdvisor">
                    <img src="https://cdn.simpleicons.org/tripadvisor" alt="TripAdvisor" class="tripadvisor-large-icon">
                </a>
            </div>

            <div class="col-lg-4">
                <h5 class="fw-bold mb-3 text-warning">
                    <i class="fas fa-plane me-2"></i> FUNTREK RD
                </h5>
                <p class="opacity-75">
                    Tu agencia de confianza para tours, excursiones y traslados en República Dominicana.
                </p>
            </div>

            <div class="col-lg-3">
                <h6 class="fw-bold mb-3 text-warning">
                    Enlaces
                </h6>
                <ul class="list-unstyled">
                    <li><a href="<?= APP_URL ?>/paquetes">Tours</a></li>
                    <li><a href="<?= APP_URL ?>/excursiones">Excursiones</a></li>
                    <li><a href="<?= APP_URL ?>/transfers">Transfers</a></li>
                    <li><a href="<?= APP_URL ?>/brokers">Brokers</a></li>
                    <li><a href="<?= APP_URL ?>/contacto">Contacto</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6 class="fw-bold mb-3 text-warning">
                    Contacto
                </h6>
                <!-- <p><i class="fas fa-phone me-2"></i> (829) 398-8953 </p> -->
                <p><i class="fas fa-phone me-2"></i> (849) 457-0890</p>
                <p><i class="fas fa-envelope me-2"></i> funtrek@gmail.com</p>
                <p><i class="fas fa-map-marker-alt me-2"></i> Punta Cana, RD</p>
            </div>
        </div>

        <hr class="opacity-25 my-4">

        <div class="text-center opacity-75">
            &copy; <?= date('Y') ?> FUNTREK RD · Todos los derechos reservados
        </div>
    </div>
</footer>

<!-- PWA Install Prompt (Hidden by default) -->
<div id="pwa-install-prompt" style="display: none; position: fixed; bottom: 85px; left: 20px; right: 20px; background: #fff; padding: 15px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); z-index: 9999; border: 1px solid #eee;">
    <div style="display: flex; align-items: center; gap: 15px;">
        <img src="<?= APP_URL ?>/assets/images/pwa-icon-512.png" style="width: 50px; height: 50px; border-radius: 10px; object-fit: cover;" alt="App Icon">
        <div style="flex: 1;">
            <h6 style="margin: 0; font-weight: bold; color: #1D3557; font-size: 16px;">Instalar App</h6>
            <p style="margin: 0; color: #666; font-size: 13px;">Añade Funtrek RD a tu pantalla de inicio.</p>
        </div>
        <button id="pwa-install-btn" style="background: #0077B6; color: #fff; border: none; padding: 8px 18px; border-radius: 20px; font-weight: bold; font-size: 14px;">Instalar</button>
        <button id="pwa-close-btn" style="background: none; border: none; color: #999; font-size: 24px; padding: 0 5px;">&times;</button>
    </div>
</div>

<!-- jsPDF para exportar PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/modules/cart.css?v=1.0.2">
<script>
(function () {
    var toast = document.getElementById('cart-toast');
    if (toast) {
        var dismiss = document.getElementById('cartToastDismiss');
        var hide = function () {
            toast.style.display = 'none';
        };
        if (dismiss) dismiss.addEventListener('click', hide);
        setTimeout(hide, 8000);
        try {
            sessionStorage.setItem('cart_last_activity', String(Date.now()));
            sessionStorage.removeItem('cart_remind_dismissed');
        } catch (e) {}
    }

    var cartCount = <?= (int) $footerCartCount ?>;
    if (cartCount < 1) return;

    var isCartPage = /\/carrito(\/|$)/.test(window.location.pathname);
    if (isCartPage) return;

    var REMIND_MS = 3 * 60 * 1000;
    var timer = setTimeout(function () {
        try {
            if (sessionStorage.getItem('cart_remind_dismissed') === '1') return;
        } catch (e) {}

        if (document.getElementById('cart-reminder-bar')) return;

        var bar = document.createElement('div');
        bar.id = 'cart-reminder-bar';
        bar.className = 'cart-reminder-bar';
        bar.innerHTML = '<p><i class="fas fa-shopping-basket me-2"></i>Tienes ' + cartCount + ' artículo(s) en tu carrito.</p>' +
            '<a href="<?= APP_URL ?>/carrito">Continuar</a>' +
            '<button type="button" class="cart-reminder-close" aria-label="Cerrar">&times;</button>';
        document.body.appendChild(bar);
        bar.querySelector('.cart-reminder-close').addEventListener('click', function () {
            bar.remove();
            try { sessionStorage.setItem('cart_remind_dismissed', '1'); } catch (e) {}
        });
    }, REMIND_MS);
})();
</script>
<script>
    // Register Service Worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('<?= APP_URL ?>/sw.js')
                .then(reg => console.log('PWA Service Worker Registered'))
                .catch(err => console.log('PWA SW Error:', err));
        });
    }

    let deferredPrompt;
    const installPrompt = document.getElementById('pwa-install-prompt');
    const installBtn = document.getElementById('pwa-install-btn');
    const closeBtn = document.getElementById('pwa-close-btn');

    window.addEventListener('beforeinstallprompt', (e) => {
        // Prevent Chrome 67 and earlier from automatically showing the prompt
        e.preventDefault();
        // Stash the event so it can be triggered later.
        deferredPrompt = e;
        // Show our custom UI if it wasn't dismissed before
        if (!localStorage.getItem('pwa-prompt-dismissed')) {
            installPrompt.style.display = 'block';
        }
    });

    installBtn.addEventListener('click', (e) => {
        if (!deferredPrompt) return;
        // hide our install promotion
        installPrompt.style.display = 'none';
        // Show the prompt
        deferredPrompt.prompt();
        // Wait for the user to respond to the prompt
        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('User accepted the A2HS prompt');
            } else {
                console.log('User dismissed the A2HS prompt');
            }
            deferredPrompt = null;
        });
    });

    closeBtn.addEventListener('click', () => {
        installPrompt.style.display = 'none';
        localStorage.setItem('pwa-prompt-dismissed', 'true');
    });

    // Detectar si ya está instalada
    window.addEventListener('appinstalled', (evt) => {
        console.log('Funtrek RD App instalada con éxito');
        installPrompt.style.display = 'none';
    });
</script>
</body>

</html>