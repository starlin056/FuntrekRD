<?php $customCss = ['modules/public-packages.css']; ?>
<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>
<?php include APP_ROOT . '/app/views/layouts/navigation.php'; ?>

<main class="py-5" style="min-height: 60vh; display: flex; align-items: center;">
    <div class="container text-center py-5">
        <div class="mb-4">
            <i class="fas fa-compass fa-4x text-warning mb-3"></i>
            <h1 class="h2 fw-bold text-dark">Paquete no encontrado</h1>
            <p class="text-muted mx-auto" style="max-width: 500px;">
                El tour o paquete que buscas no está disponible actualmente o el enlace ha cambiado. Te invitamos a explorar nuestro catálogo de opciones disponibles.
            </p>
        </div>
        <div class="d-flex justify-content-center gap-3">
            <a href="<?= APP_URL ?>/paquetes" class="btn btn-primary px-4 py-2" style="background:#0077B6; border-color:#0077B6;">
                <i class="fas fa-suitcase me-2"></i>Ver todos los paquetes
            </a>
            <a href="<?= APP_URL ?>/" class="btn btn-outline-secondary px-4 py-2">
                <i class="fas fa-home me-2"></i>Ir al inicio
            </a>
        </div>
    </div>
</main>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
