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
        <p class="text-uppercase small fw-bold text-primary mb-2" style="letter-spacing:0.08em;">Catálogo dinámico</p>
        <h1 class="display-6 fw-bold mb-3">Cursos disponibles</h1>
        <p class="lead text-secondary mb-0">
            Filtra el catálogo por categoría, nivel o búsqueda. Cada tarjeta proviene de la base de datos.
        </p>
    </div>
</section>

<section class="container pb-5 pt-4">
    <?php if (count($courses) === 0): ?>
        <div class="empty-state fade-up">
            <i data-lucide="book-open" style="width:56px;height:56px;color:var(--ink-300);"></i>
            <h3 class="empty-state__title">Catálogo vacío</h3>
            <p class="empty-state__message">Aún no hay cursos publicados. Cuando se agreguen aparecerán aquí.</p>
            <a class="btn btn-outline-primary mt-2" href="admin.php">
                <i data-lucide="plus"></i> Crear el primer curso
            </a>
        </div>
    <?php else: ?>
        <div class="filter-toolbar fade-up mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-lg-5">
                    <label class="filter-group__label mb-2 d-block" for="courseSearch">Buscar curso</label>
                    <div class="search-box">
                        <i class="search-box__icon" data-lucide="search"></i>
                        <input
                            type="search"
                            class="form-control search-box__input"
                            id="courseSearch"
                            placeholder="Buscar por nombre, categoría o palabra clave…"
                            autocomplete="off"
                        >
                        <button class="search-box__clear" type="button" aria-label="Limpiar búsqueda">
                            <i data-lucide="x" style="width:14px;height:14px;"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-md-end gap-3">
                        <span class="small text-secondary" id="resultsCountWrap">
                            <span id="resultsCount"><?= count($courses) ?> cursos</span>
                        </span>
                        <button class="btn btn-outline-secondary btn-sm" type="button" id="resetFilters">
                            <i data-lucide="rotate-ccw"></i> Limpiar filtros
                        </button>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-md-6">
                    <div class="filter-group">
                        <span class="filter-group__label">
                            <i data-lucide="layers" style="width:13px;height:13px;"></i>
                            Categoría
                        </span>
                        <div class="filter-pills">
                            <button type="button" class="filter-pill is-active" data-filter="category" data-value="todos">Todas</button>
                            <?php foreach ($categories as $category): ?>
                                <button type="button" class="filter-pill" data-filter="category" data-value="<?= e($category) ?>"><?= e($category) ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="filter-group">
                        <span class="filter-group__label">
                            <i data-lucide="bar-chart-2" style="width:13px;height:13px;"></i>
                            Nivel
                        </span>
                        <div class="filter-pills">
                            <button type="button" class="filter-pill is-active" data-filter="level" data-value="todos">Todos</button>
                            <?php foreach ($levels as $level): ?>
                                <button type="button" class="filter-pill" data-filter="level" data-value="<?= e($level) ?>"><?= e($level) ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4" id="coursesGrid">
            <?php foreach ($courses as $idx => $course): ?>
                <div
                    class="col-md-6 col-xl-4 course-item reveal"
                    style="--i:<?= $idx % 6 ?>;"
                    data-category="<?= e($course['category']) ?>"
                    data-level="<?= e($course['level']) ?>"
                    data-search="<?= e(mb_strtolower($course['title'] . ' ' . $course['category'] . ' ' . $course['description'] . ' ' . $course['modality'])) ?>"
                >
                    <article class="course-card h-100">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <span class="badge text-bg-primary"><?= e($course['category']) ?></span>
                            <span class="small text-secondary d-inline-flex align-items-center gap-1">
                                <i data-lucide="clock" style="width:14px;height:14px;"></i>
                                <?= e($course['duration_hours']) ?> horas
                            </span>
                        </div>
                        <h2 class="h5 fw-bold"><?= e($course['title']) ?></h2>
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

        <div class="empty-state d-none mt-3" id="filterEmptyState">
            <svg class="empty-state__illustration" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="42" cy="42" r="22" stroke="currentColor" stroke-width="2.5"/>
                <line x1="58" y1="58" x2="76" y2="76" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="34" y1="42" x2="50" y2="42" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
            <h3 class="empty-state__title">No encontramos cursos</h3>
            <p class="empty-state__message">Prueba con otros filtros o limpia la búsqueda para ver todo el catálogo.</p>
            <button type="button" class="btn btn-outline-primary mt-2" id="resetFiltersAlt">
                <i data-lucide="rotate-ccw"></i> Limpiar filtros
            </button>
        </div>
    <?php endif; ?>
</section>

<style>
    .filter-toolbar {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        padding: var(--space-lg);
        box-shadow: var(--shadow-sm);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // El botón alternativo del empty-state también limpia los filtros
        const altReset = document.getElementById('resetFiltersAlt');
        const mainReset = document.getElementById('resetFilters');
        if (altReset && mainReset) {
            altReset.addEventListener('click', () => mainReset.click());
        }
    });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
