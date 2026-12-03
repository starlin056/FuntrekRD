<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>
<?php require APP_ROOT . '/app/views/layouts/navigation.php'; ?>

<div class="container py-5">
    <div class="text-center">
        <div class="mb-4">
            <i class="fas fa-times-circle text-danger" style="font-size: 5rem;"></i>
        </div>
        <h1 class="display-4">Regresaste de PayPal</h1>
        <p class="lead">
            Contacta a nuestro equipo para consultar el pago o solicitar cambios en tu reserva
            <strong><?= htmlspecialchars($booking['booking_reference'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>.
        </p>
        
        <div class="mt-4">
            <a href="<?= APP_URL ?>/contacto" class="btn btn-primary me-2">Contactar</a>
            <a href="<?= APP_URL ?>/" class="btn btn-outline-secondary">Volver al inicio</a>
        </div>
    </div>
</div>

<?php require_once APP_ROOT . '/app/views/layouts/footer.php'; ?>
