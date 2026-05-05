    </main>
    <footer class="site-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 footer-grid">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="navbar-brand__mark" aria-hidden="true" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);">
                            <i data-lucide="graduation-cap" style="width:16px;height:16px;color:#fff;"></i>
                        </span>
                        <span class="fw-bold text-white">Academia Cursos</span>
                    </div>
                    <p class="mb-0 small" style="color:#94a3b8;max-width:380px;">
                        Plataforma educativa con cursos de programación, datos y diseño. Información administrada en SQLite y actualizada en tiempo real.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <p class="text-uppercase fw-bold small mb-2" style="color:#94a3b8;letter-spacing:0.08em;font-size:0.7rem;">Navegación</p>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a class="footer-link" href="index.php">Inicio</a></li>
                        <li><a class="footer-link" href="cursos.php">Catálogo de cursos</a></li>
                        <li><a class="footer-link" href="admin.php">Administración</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <p class="text-uppercase fw-bold small mb-2" style="color:#94a3b8;letter-spacing:0.08em;font-size:0.7rem;">Proyecto</p>
                    <p class="small mb-1" style="color:#cbd5e1;">Proyecto Final de Programación Web</p>
                    <p class="small mb-0" style="color:#94a3b8;">PHP 8 · SQLite · Bootstrap 5</p>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pt-3" style="border-top:1px solid rgba(255,255,255,.08);">
                <span class="small" style="color:#94a3b8;">&copy; <?= date('Y') ?> Academia Cursos · Todos los derechos reservados.</span>
                <span class="small" style="color:#94a3b8;">Construido con cuidado y atención al detalle.</span>
            </div>
        </div>
    </footer>

    <style>
        .footer-link {
            color: #cbd5e1;
            text-decoration: none;
            transition: color var(--dur-fast);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .footer-link:hover {
            color: #fff;
        }
        .footer-link::before {
            content: '→';
            opacity: 0;
            transform: translateX(-4px);
            transition: opacity var(--dur-fast), transform var(--dur-fast);
        }
        .footer-link:hover::before {
            opacity: 1;
            transform: none;
        }
    </style>

    <?php
    $toastPartial = __DIR__ . '/toast.php';
    $modalPartial = __DIR__ . '/confirm-modal.php';
    if (file_exists($toastPartial)) require $toastPartial;
    if (file_exists($modalPartial)) require $modalPartial;
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="assets/js/ui.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Inicializar iconos Lucide
        if (window.lucide) {
            window.lucide.createIcons();
        }

        // Navbar shrink al scroll
        (function () {
            const nav = document.getElementById('siteNav');
            if (!nav) return;
            const onScroll = () => {
                if (window.scrollY > 24) nav.classList.add('is-scrolled');
                else nav.classList.remove('is-scrolled');
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        })();
    </script>
</body>
</html>
