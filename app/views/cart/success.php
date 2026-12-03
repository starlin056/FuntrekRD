<?php $customCss = ['modules/cart.css']; ?>
<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>
<?php require APP_ROOT . '/app/views/layouts/navigation.php'; ?>

<div class="cart-page">
    <div class="container py-5">
        <div class="cart-success">
            <h1>¡Listo!</h1>
            <p>Tu solicitud fue registrada. Revisa las referencias abajo.</p>
            <ul class="cart-success-list">
                <?php foreach ($bookings as $b): ?>
                    <?php $paymentLabel = match ($b['payment_status'] ?? 'pending') {
                        'paid' => 'Pagado',
                        'refunded' => 'Reembolsado',
                        default => 'Pendiente de verificación',
                    }; ?>
                    <li>
                        <strong><?= htmlspecialchars($b['booking_reference'] ?? ('#' . $b['id'])) ?></strong>
                        — $<?= number_format((float)($b['total_price'] ?? 0), 2) ?>
                        <span class="text-muted">· <?= $paymentLabel ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="text-muted">Método: <?= htmlspecialchars(ucfirst($payment_method ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
            <a href="<?= APP_URL ?>/" class="cart-btn-primary">Volver al inicio</a>
        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
