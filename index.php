<?php
require __DIR__ . '/includes/db.php';

$pageTitle = 'Inicio';
$activePage = 'inicio';
$allCourses = getCourses($pdo);
$featuredCourses = array_slice($allCourses, 0, 3);
$totalCourses = count($allCourses);
$totalCategories = count(getDistinctValues($pdo, 'category'));

require __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-4 py-3">
            <div class="col-lg-7">
                <span class="badge text-bg-light mb-3 fade-up" style="--i:0;">
                    <i data-lucide="sparkles" style="width:14px;height:14px;"></i>
                    Aprendizaje práctico
                </span>
                <h1 class="display-5 fw-bold mb-3 fade-up" style="--i:1;">
                    Cursos para desarrollar nuevas habilidades digitales
                </h1>
                <p class="lead mb-4 fade-up" style="--i:2; color:rgba(255,255,255,.92); max-width:540px;">
                    Explora cursos de programación, datos y diseño creados para estudiantes que quieren avanzar con proyectos reales.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 fade-up" style="--i:3;">
                    <a class="btn btn-light btn-lg" href="cursos.php">
                        <i data-lucide="book-open"></i> Ver cursos
                    </a>
                    <a class="btn btn-outline-light btn-lg" href="admin.php">
                        <i data-lucide="settings"></i> Administrar catálogo
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-panel p-4 fade-up" style="--i:4;">
                    <p class="text-uppercase small fw-bold mb-3" style="color:var(--brand-700); letter-spacing:0.08em;">Resumen del catálogo</p>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="metric-box">
                                <span class="metric-value" data-counter data-target="<?= (int) $totalCourses ?>">0</span>
                                <span class="metric-label">Cursos activos</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-box">
                                <span class="metric-value" data-counter data-target="<?= (int) $totalCategories ?>">0</span>
                                <span class="metric-label">Categorías</span>
                            </div>
                        </div>
                    </div>
                    <p class="mt-3 mb-0 small" style="color:var(--ink-500);">
                        <i data-lucide="database" style="width:14px;height:14px;"></i>
                        La información se guarda en SQLite y se actualiza desde el panel administrativo.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-2" style="letter-spacing:0.08em;">Selección destacada</p>
            <h2 class="h1 fw-bold mb-2">Cursos destacados</h2>
            <p class="text-secondary mb-0">Los más recientes del catálogo, cargados directamente desde la base de datos.</p>
        </div>
        <a class="btn btn-primary" href="cursos.php">
            Explorar catálogo completo
            <i data-lucide="arrow-right"></i>
        </a>
    </div>

    <?php if (empty($featuredCourses)): ?>
        <div class="empty-state">
            <i data-lucide="book-open" style="width:56px;height:56px;color:var(--ink-300);"></i>
            <h3 class="empty-state__title">Aún no hay cursos publicados</h3>
            <p class="empty-state__message">Cuando se agreguen cursos al catálogo aparecerán aquí.</p>
            <a class="btn btn-outline-primary mt-2" href="admin.php">
                <i data-lucide="plus"></i> Crear el primer curso
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($featuredCourses as $idx => $course): ?>
                <div class="col-md-6 col-xl-4 reveal" style="--i:<?= $idx ?>;">
                    <article class="course-card h-100">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <span class="badge text-bg-primary"><?= e($course['category']) ?></span>
                            <span class="small text-secondary d-inline-flex align-items-center gap-1">
                                <i data-lucide="clock" style="width:14px;height:14px;"></i>
                                <?= e($course['duration_hours']) ?> h
                            </span>
                        </div>
                        <h3 class="h5 fw-bold"><?= e($course['title']) ?></h3>
                        <p class="text-secondary"><?= e($course['description']) ?></p>
                        <div class="d-flex flex-wrap gap-2 mt-auto">
                            <span class="chip">
                                <i data-lucide="award" style="width:13px;height:13px;"></i>
                                <?= e($course['level']) ?>
                            </span>
                            <span class="chip">
                                <i data-lucide="map-pin" style="width:13px;height:13px;"></i>
                                <?= e($course['modality']) ?>
                            </span>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
