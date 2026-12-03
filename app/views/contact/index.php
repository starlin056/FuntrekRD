<?php $customCss = ['modules/contact.css']; ?>
<?php require_once APP_ROOT . '/app/views/layouts/header.php'; ?>
<?php require_once APP_ROOT . '/app/views/layouts/navigation.php'; ?>

<!-- =====================================================
     HERO CONTACTO – versión sutil pero coherente
===================================================== -->
<section class="contact-hero">
    <div class="contact-hero-bg" id="contactHeroBg"></div>
    <div class="contact-grain" aria-hidden="true"></div>

    <div class="container contact-hero-content">
        <div class="contact-hero-inner text-center" data-anim="fadeUp" data-delay="0">
            <div class="contact-eyebrow">
                <span class="contact-pulse"></span>
                <i class="fas fa-envelope"></i>
                Contacto
            </div>
            <h1 class="contact-title">
                Contacto FunTrek RD
                <span class="contact-title-bar"></span>
            </h1>
            <p class="contact-subtitle">
                Traslados privados, tours y excursiones en Punta Cana y toda República Dominicana
            </p>
        </div>
    </div>

    <!-- Olas decorativas -->
    <div class="contact-waves" aria-hidden="true">
        <svg class="contact-wave contact-wave-back" viewBox="0 0 1440 90" preserveAspectRatio="none">
            <path fill="rgba(202,240,248,.45)" d="M0,45 C240,80 480,10 720,45 C960,80 1200,20 1440,45 L1440,90 L0,90 Z" />
        </svg>
        <svg class="contact-wave contact-wave-front" viewBox="0 0 1440 90" preserveAspectRatio="none">
            <path fill="#EAF6FF" d="M0,58 C180,28 360,78 540,58 C720,38 900,72 1080,56 C1260,40 1380,62 1440,58 L1440,90 L0,90 Z" />
        </svg>
    </div>
</section>

<!-- =====================================================
     CONTENIDO PRINCIPAL (tarjetas gemelas)
===================================================== -->
<section class="contact-main">
    <div class="container">
        <div class="row g-4">

            <!-- Tarjeta: Quiénes somos -->
            <div class="col-lg-7" data-reveal data-reveal-delay="0">
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="fas fa-flag-checkered"></i>
                    </div>
                    <h2 class="contact-card-title">Quiénes somos</h2>
                    <div class="contact-card-body">
                        <p class="contact-text">
                            <strong>FunTrek RD</strong> es una empresa profesional de transporte turístico y excursiones con sede en <strong>Punta Cana, República Dominicana</strong>, especializada en <strong>traslados privados desde aeropuertos</strong>, transporte entre hoteles y tours inolvidables por toda la isla.
                        </p>
                        <p class="contact-text">
                            Nuestra prioridad es la <strong>seguridad, puntualidad, comodidad y un servicio personalizado de primer nivel</strong>. Ya sea que necesites un traslado confiable desde el aeropuerto o quieras explorar lo mejor de República Dominicana, <strong>FunTrek RD es tu mejor elección</strong>.
                        </p>
                        <ul class="contact-list">
                            <li><i class="fas fa-check-circle"></i> 🚐 <strong>Traslados Privados desde Aeropuertos</strong></li>
                            <li><i class="fas fa-check-circle"></i> 🌴 <strong>Tours y Experiencias en la Isla</strong></li>
                            <li><i class="fas fa-check-circle"></i> ⭐ <strong>Servicio Seguro, Confiable y Amigable</strong></li>
                        </ul>
                        <p class="contact-quote">
                            <i class="fas fa-quote-left me-2"></i>Explora la isla. Vive la emoción.<i class="fas fa-quote-right ms-2"></i>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta: Información de contacto -->
            <div class="col-lg-5" data-reveal data-reveal-delay="100">
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="fas fa-address-card"></i>
                    </div>
                    <h2 class="contact-card-title">Información de contacto</h2>
                    <div class="contact-card-body">
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fas fa-user-tie"></i></div>
                            <div class="contact-info-content">
                                <strong>CEO:</strong><br>
                                Edwin Ariel Hernandez
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="contact-info-content">
                                <strong>Ubicación:</strong><br>
                                Punta Cana, República Dominicana
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
                            <div class="contact-info-content">
                                <strong>Teléfono / WhatsApp:</strong><br>
                                <a href="tel:18494570890" class="contact-link">(849) 457-0890</a>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                            <div class="contact-info-content">
                                <strong>Correo:</strong><br>
                                <a href="mailto:funtrek@gmail.com" class="contact-link">funtrek@gmail.com</a>
                            </div>
                        </div>

                        <div class="contact-buttons mt-4">
                            <a href="https://wa.me/18494570890?text=Hola%20FunTrek%20RD,%20deseo%20más%20información"
                                target="_blank"
                                class="contact-btn-wa">
                                <i class="fab fa-whatsapp me-2"></i> Chatear por WhatsApp
                            </a>
                        </div>

                        <hr class="contact-divider">

                        <div class="contact-social">
                            <h3 class="contact-social-title">Síguenos en Redes</h3>

                            <a href="https://instagram.com/FunTrekRD" target="_blank" class="contact-social-link">
                                <i class="fab fa-instagram me-2"></i> @FunTrekRD
                            </a>

                            <a href="https://www.facebook.com/people/Funtrek-RD/pfbid0p5LwNvnSHpD8kpESwKWGtBBnnpCMeXuZyy94P165SDxkkxGyv35RsWXi9zUQ86HAl/?rdid=9xYV0CF7hSCg6hRo&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F15fJrXRSv34%2F"
                                target="_blank"
                                class="contact-social-link">
                                <i class="fab fa-facebook me-2"></i> FunTrek RD
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

    <!-- Mapa (tarjeta independiente) -->
    <div class="mt-5" data-reveal data-reveal-delay="200">
        <div class="contact-map-card">
            <div class="contact-map-header">
                <i class="fas fa-map-marked-alt"></i>
                <span>Nuestra ubicación</span>
            </div>
            <div class="contact-map-body">
                <iframe
                    src="https://www.google.com/maps?q=Punta%20Cana%20Dominican%20Republic&output=embed"
                    width="100%"
                    height="380"
                    style="border:0; border-radius: 0 0 20px 20px;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
    </div>
</section>

<?php require_once APP_ROOT . '/app/views/layouts/footer.php'; ?>
<script>
    (function() {
        'use strict';

        // Animación de entrada del hero
        function initHeroAnims() {
            document.querySelectorAll('[data-anim]').forEach(el => {
                const delay = parseInt(el.dataset.delay || 0);
                setTimeout(() => el.classList.add('anim-in'), delay);
            });
        }

        // Olas
        function initWaves() {
            const waves = ['.contact-wave-back', '.contact-wave-front'];
            waves.forEach((sel, i) => {
                const el = document.querySelector(sel);
                if (el) setTimeout(() => el.classList.add('wave-enter'), i * 180);
            });
        }

        // Scroll reveal
        function initReveal() {
            const obs = new IntersectionObserver(entries => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        const delay = parseInt(e.target.dataset.revealDelay || 0);
                        setTimeout(() => e.target.classList.add('revealed'), delay);
                        obs.unobserve(e.target);
                    }
                });
            }, {
                threshold: .12,
                rootMargin: '0px 0px -40px 0px'
            });
            document.querySelectorAll('[data-reveal]').forEach(el => obs.observe(el));
        }

        // Parallax sutil en el fondo del hero
        function initParallax() {
            const bg = document.querySelector('.contact-hero-bg');
            if (!bg || window.matchMedia('(prefers-reduced-motion:reduce)').matches) return;
            let tick = false;
            window.addEventListener('scroll', () => {
                if (!tick) {
                    requestAnimationFrame(() => {
                        bg.style.transform = `translateY(${window.scrollY * 0.2}px)`;
                        tick = false;
                    });
                    tick = true;
                }
            }, {
                passive: true
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            initHeroAnims();
            initWaves();
            initReveal();
            initParallax();
        });
    })();
</script>