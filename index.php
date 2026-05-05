<?php
require __DIR__ . '/includes/db.php';

$pageTitle = 'Inicio';
$activePage = 'inicio';
$courses = array_slice(getCourses($pdo), 0, 3);

require __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge text-bg-light mb-3">Aprendizaje practico</span>
                <h1 class="display-5 fw-bold mb-3">Cursos para desarrollar nuevas habilidades digitales</h1>
                <p class="lead mb-4">Explora cursos de programacion, datos y diseno creados para estudiantes que quieren avanzar con proyectos reales.</p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a class="btn btn-light btn-lg" href="cursos.php">Ver cursos</a>
                    <a class="btn btn-outline-light btn-lg" href="admin.php">Administrar catalogo</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-panel p-4">
                    <p class="text-uppercase small fw-bold mb-2">Resumen del catalogo</p>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="metric-box">
                                <span class="metric-value"><?= count(getCourses($pdo)) ?></span>
                                <span class="metric-label">Cursos activos</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-box">
                                <span class="metric-value"><?= count(getDistinctValues($pdo, 'category')) ?></span>
                                <span class="metric-label">Categorias</span>
                            </div>
                        </div>
                    </div>
                    <p class="mt-3 mb-0">La informacion se guarda en SQLite y se actualiza desde el panel administrativo.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h1 fw-bold mb-2">Cursos destacados</h2>
            <p class="text-secondary mb-0">Estos cursos se cargan directamente desde la base de datos.</p>
        </div>
        <a class="btn btn-primary" href="cursos.php">Explorar catalogo completo</a>
    </div>

    <div class="row g-4">
        <?php foreach ($courses as $course): ?>
            <div class="col-md-6 col-xl-4">
                <article class="course-card h-100">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <span class="badge text-bg-primary"><?= e($course['category']) ?></span>
                        <span class="small text-secondary"><?= e($course['duration_hours']) ?> h</span>
                    </div>
                    <h3 class="h5 fw-bold"><?= e($course['title']) ?></h3>
                    <p class="text-secondary"><?= e($course['description']) ?></p>
                    <div class="d-flex flex-wrap gap-2 mt-auto">
                        <span class="chip"><?= e($course['level']) ?></span>
                        <span class="chip"><?= e($course['modality']) ?></span>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
