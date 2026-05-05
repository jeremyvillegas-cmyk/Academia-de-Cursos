<?php
require __DIR__ . '/includes/db.php';

$pageTitle = 'Cursos';
$activePage = 'cursos';
$courses = getCourses($pdo);
$categories = getDistinctValues($pdo, 'category');
$levels = getDistinctValues($pdo, 'level');

require __DIR__ . '/includes/header.php';
?>

<section class="page-heading py-5">
    <div class="container">
        <p class="text-uppercase small fw-bold text-primary mb-2">Catalogo dinamico</p>
        <h1 class="display-6 fw-bold mb-3">Cursos disponibles</h1>
        <p class="lead text-secondary mb-0">Filtra el catalogo por categoria o nivel. Cada tarjeta proviene de SQLite.</p>
    </div>
</section>

<section class="container pb-5">
    <div class="filter-bar mb-4">
        <div>
            <label class="form-label fw-semibold" for="categoryFilter">Categoria</label>
            <select class="form-select js-course-filter" id="categoryFilter" data-filter="category">
                <option value="todos">Todas</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category) ?>"><?= e($category) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="form-label fw-semibold" for="levelFilter">Nivel</label>
            <select class="form-select js-course-filter" id="levelFilter" data-filter="level">
                <option value="todos">Todos</option>
                <?php foreach ($levels as $level): ?>
                    <option value="<?= e($level) ?>"><?= e($level) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-outline-secondary align-self-end" type="button" id="resetFilters">Limpiar filtros</button>
    </div>

    <div class="alert alert-info d-none" id="filterMessage" role="alert"></div>

    <div class="row g-4" id="coursesGrid">
        <?php foreach ($courses as $course): ?>
            <div class="col-md-6 col-xl-4 course-item" data-category="<?= e($course['category']) ?>" data-level="<?= e($course['level']) ?>">
                <article class="course-card h-100">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <span class="badge text-bg-primary"><?= e($course['category']) ?></span>
                        <span class="small text-secondary"><?= e($course['duration_hours']) ?> horas</span>
                    </div>
                    <h2 class="h5 fw-bold"><?= e($course['title']) ?></h2>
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
