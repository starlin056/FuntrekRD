<?php
require_once APP_ROOT . '/app/core/Cart.php';
$customCss = ['modules/client.css', 'modules/cart.css'];
?>
<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>
<?php require APP_ROOT . '/app/views/layouts/navigation.php'; ?>

<div class="cart-page">
    <div class="container py-4 py-lg-5">
        <h1 class="cart-page-title">Tu carrito</h1>
        <p class="cart-page-sub">Agrega varios tours, excursiones o transfers y continúa en un solo paso. No necesitas crear cuenta.</p>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (empty($items)): ?>
            <div class="cart-empty">
                <i class="fas fa-shopping-basket"></i>
                <p>No hay productos en el carrito.</p>
                <a href="<?= APP_URL ?>/paquetes" class="cart-btn-primary">Explorar tours</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-lines">
                    <?php foreach ($items as $line):
                        $key = $line['cart_key'] ?? '';
                        $lineTotal = Cart::lineTotal($line);
                    ?>
                        <article class="cart-line">
                            <?php if (!empty($line['image'])): ?>
                                <img src="<?= htmlspecialchars($line['image'], ENT_QUOTES, 'UTF-8') ?>" alt="" class="cart-line-img">
                            <?php endif; ?>
                            <div class="cart-line-body">
                                <h2><?= htmlspecialchars((string)($line['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="cart-line-meta">
                                    <?= htmlspecialchars(ucfirst((string)($line['item_type'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                                    · <?= (int)($line['adults'] ?? 1) ?> adulto(s)
                                    <?php if (!empty($line['children'])): ?>
                                        · <?= (int)$line['children'] ?> niño(s)
                                    <?php endif; ?>
                                </p>
                                <p class="cart-line-price">$<?= number_format($lineTotal, 2) ?></p>
                                <a href="<?= APP_URL ?>/carrito/remove/<?= urlencode($key) ?>" class="cart-line-remove">Quitar</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <aside class="cart-checkout-card">
                    <h3>Continuar</h3>
                    <p class="cart-total-label">Total estimado</p>
                    <p class="cart-total">$<?= number_format($total, 2) ?></p>

                    <form method="POST" action="<?= APP_URL ?>/carrito/process" class="cart-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                        <label class="cart-label">Nombre completo *</label>
                        <input type="text" name="name" class="cart-input" required value="<?= htmlspecialchars($userData['name'] ?? '') ?>">

                        <label class="cart-label">Correo *</label>
                        <input type="email" name="email" class="cart-input" required value="<?= htmlspecialchars($userData['email'] ?? '') ?>">

                        <label class="cart-label">Teléfono / WhatsApp *</label>
                        <input type="tel" name="phone" class="cart-input" required placeholder="+1 849 457 0890">

                        <label class="cart-label">Fecha del viaje *</label>
                        <input type="date" name="travel_date" class="cart-input" required min="<?= date('Y-m-d') ?>">

                        <label class="cart-label">Notas</label>
                        <textarea name="requests" class="cart-input" rows="2" placeholder="Peticiones especiales…"></textarea>

                        <input type="hidden" name="payment_method" id="cartPayMethod" value="paypal">

                        <div class="cart-pay-row">
                            <label><input type="radio" name="pay_ui" value="paypal" checked> PayPal</label>
                            <label><input type="radio" name="pay_ui" value="cash"> Efectivo</label>
                        </div>

                        <button type="submit" class="cart-btn-primary cart-btn-submit" id="cartSubmitBtn">
                            <i class="fas fa-arrow-right"></i> Continuar
                        </button>
                    </form>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>

<script>
document.querySelectorAll('input[name="pay_ui"]').forEach(function (r) {
    r.addEventListener('change', function () {
        var v = document.querySelector('input[name="pay_ui"]:checked').value;
        document.getElementById('cartPayMethod').value = v;
        var btn = document.getElementById('cartSubmitBtn');
        if (v === 'cash') {
            btn.innerHTML = '<i class="fas fa-arrow-right"></i> Continuar (efectivo)';
        } else {
            btn.innerHTML = '<i class="fab fa-paypal"></i> Continuar a PayPal';
        }
    });
});
</script>