<?php
require __DIR__ . '/includes/db.php';

$pageTitle = 'Administración';
$activePage = 'admin';
$errors = [];
$statusMessages = [
    'created' => 'Curso creado correctamente.',
    'updated' => 'Curso actualizado correctamente.',
    'deleted' => 'Curso eliminado correctamente.',
];

$formData = [
    'id' => '',
    'title' => '',
    'category' => '',
    'level' => '',
    'duration_hours' => '',
    'modality' => '',
    'description' => '',
];

function redirectToAdmin(string $status): void
{
    header('Location: admin.php?status=' . urlencode($status));
    exit;
}

function cleanInput(string $value): string
{
    return trim(mb_substr($value, 0, 500));
}

function fieldClass(array $errors, string $field, string $base = 'form-control'): string
{
    return $base . (isset($errors[$field]) ? ' is-invalid' : '');
}

function fieldError(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return '<div class="invalid-feedback d-block">' . e($errors[$field]) . '</div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            try {
                $statement = $pdo->prepare('DELETE FROM courses WHERE id = :id');
                $statement->execute([':id' => $id]);
                redirectToAdmin('deleted');
            } catch (PDOException $e) {
                error_log('Admin delete failed: ' . $e->getMessage());
                $errors['_general'] = str_contains($e->getMessage(), 'readonly')
                    ? 'No se pudo eliminar: la base de datos está en modo solo lectura.'
                    : 'No se pudo eliminar el curso. Inténtalo de nuevo.';
            }
        } else {
            $errors['_general'] = 'No se pudo identificar el curso para eliminar.';
        }
    }

    if ($action === 'create' || $action === 'update') {
        $formData = [
            'id' => cleanInput($_POST['id'] ?? ''),
            'title' => cleanInput($_POST['title'] ?? ''),
            'category' => cleanInput($_POST['category'] ?? ''),
            'level' => cleanInput($_POST['level'] ?? ''),
            'duration_hours' => cleanInput($_POST['duration_hours'] ?? ''),
            'modality' => cleanInput($_POST['modality'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];

        if ($formData['title'] === '') {
            $errors['title'] = 'Escribe el nombre del curso.';
        } elseif (mb_strlen($formData['title']) < 3) {
            $errors['title'] = 'Mínimo 3 caracteres.';
        }

        if ($formData['category'] === '') {
            $errors['category'] = 'Escribe una categoría.';
        }

        if ($formData['level'] === '') {
            $errors['level'] = 'Selecciona un nivel.';
        }

        if (!filter_var($formData['duration_hours'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $errors['duration_hours'] = 'Debe ser un número entero mayor a cero.';
        }

        if ($formData['modality'] === '') {
            $errors['modality'] = 'Selecciona una modalidad.';
        }

        $descLen = mb_strlen($formData['description']);
        if ($descLen < 15) {
            $errors['description'] = $descLen === 0
                ? 'La descripción es obligatoria.'
                : 'Mínimo 15 caracteres (van ' . $descLen . ').';
        } elseif ($descLen > 500) {
            $errors['description'] = 'Máximo 500 caracteres.';
        }

        if ($action === 'update' && !filter_var($formData['id'], FILTER_VALIDATE_INT)) {
            $errors['_general'] = 'No se pudo identificar el curso para actualizar.';
        }

        if (!$errors) {
            try {
                if ($action === 'create') {
                    $statement = $pdo->prepare(
                        'INSERT INTO courses (title, category, level, duration_hours, modality, description)
                         VALUES (:title, :category, :level, :duration_hours, :modality, :description)'
                    );
                    $statement->execute([
                        ':title' => $formData['title'],
                        ':category' => $formData['category'],
                        ':level' => $formData['level'],
                        ':duration_hours' => (int) $formData['duration_hours'],
                        ':modality' => $formData['modality'],
                        ':description' => $formData['description'],
                    ]);
                    redirectToAdmin('created');
                }

                $statement = $pdo->prepare(
                    'UPDATE courses
                     SET title = :title,
                         category = :category,
                         level = :level,
                         duration_hours = :duration_hours,
                         modality = :modality,
                         description = :description
                     WHERE id = :id'
                );
                $statement->execute([
                    ':id' => (int) $formData['id'],
                    ':title' => $formData['title'],
                    ':category' => $formData['category'],
                    ':level' => $formData['level'],
                    ':duration_hours' => (int) $formData['duration_hours'],
                    ':modality' => $formData['modality'],
                    ':description' => $formData['description'],
                ]);
                redirectToAdmin('updated');
            } catch (PDOException $e) {
                error_log('Admin save failed: ' . $e->getMessage());
                $errors['_general'] = str_contains($e->getMessage(), 'readonly')
                    ? 'No se pudo guardar: la base de datos está en modo solo lectura. Verifica los permisos del archivo database/cursos.sqlite.'
                    : 'Ocurrió un error al guardar el curso. Inténtalo de nuevo.';
            }
        }
    }
}

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $editId) {
    $courseToEdit = getCourseById($pdo, $editId);

    if ($courseToEdit) {
        $formData = [
            'id' => (string) $courseToEdit['id'],
            'title' => $courseToEdit['title'],
            'category' => $courseToEdit['category'],
            'level' => $courseToEdit['level'],
            'duration_hours' => (string) $courseToEdit['duration_hours'],
            'modality' => $courseToEdit['modality'],
            'description' => $courseToEdit['description'],
        ];
    } else {
        $errors['_general'] = 'El curso solicitado no existe.';
    }
}

$courses = getCourses($pdo);
$isEditing = $formData['id'] !== '';
$status = $_GET['status'] ?? '';

require __DIR__ . '/includes/header.php';
?>

<section class="page-heading py-5">
    <div class="container">
        <p class="text-uppercase small fw-bold text-primary mb-2" style="letter-spacing:0.08em;">Panel administrativo</p>
        <h1 class="display-6 fw-bold mb-3">Gestión de cursos</h1>
        <p class="lead text-secondary mb-0">Crea, consulta, actualiza y elimina cursos guardados en SQLite.</p>
    </div>
</section>

<section class="container pb-5 pt-4">
    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <section class="form-panel fade-up">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1 d-flex align-items-center gap-2">
                            <i data-lucide="<?= $isEditing ? 'pencil' : 'plus-circle' ?>" style="width:20px;height:20px;color:var(--brand-600);"></i>
                            <?= $isEditing ? 'Editar curso' : 'Crear curso' ?>
                        </h2>
                        <p class="text-secondary mb-0 small">Completa los datos del curso.</p>
                    </div>
                    <?php if ($isEditing): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="admin.php">
                            <i data-lucide="x"></i> Cancelar
                        </a>
                    <?php endif; ?>
                </div>

                <form class="course-form js-loading-on-submit" method="post" action="admin.php" accept-charset="UTF-8" novalidate>
                    <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
                    <input type="hidden" name="id" value="<?= e($formData['id']) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="title">Nombre del curso</label>
                        <input class="<?= fieldClass($errors, 'title') ?>" type="text" id="title" name="title" value="<?= e($formData['title']) ?>" maxlength="120" required autofocus>
                        <?= fieldError($errors, 'title') ?>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="category">Categoría</label>
                            <input class="<?= fieldClass($errors, 'category') ?>" type="text" id="category" name="category" value="<?= e($formData['category']) ?>" maxlength="60" required>
                            <?= fieldError($errors, 'category') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="duration_hours">Duración (horas)</label>
                            <input class="<?= fieldClass($errors, 'duration_hours') ?>" type="number" id="duration_hours" name="duration_hours" min="1" max="999" value="<?= e($formData['duration_hours']) ?>" required>
                            <?= fieldError($errors, 'duration_hours') ?>
                        </div>
                    </div>

                    <div class="row g-3 mt-0">
                        <div class="col-md-6">
                            <label class="form-label" for="level">Nivel</label>
                            <select class="<?= fieldClass($errors, 'level', 'form-select') ?>" id="level" name="level" required>
                                <option value="">Seleccionar</option>
                                <?php foreach (['Principiante', 'Intermedio', 'Avanzado'] as $level): ?>
                                    <option value="<?= e($level) ?>" <?= $formData['level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= fieldError($errors, 'level') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="modality">Modalidad</label>
                            <select class="<?= fieldClass($errors, 'modality', 'form-select') ?>" id="modality" name="modality" required>
                                <option value="">Seleccionar</option>
                                <?php foreach (['En línea', 'Presencial', 'Híbrido'] as $modality): ?>
                                    <option value="<?= e($modality) ?>" <?= $formData['modality'] === $modality ? 'selected' : '' ?>><?= e($modality) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= fieldError($errors, 'modality') ?>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label d-flex justify-content-between align-items-end" for="description">
                            <span>Descripción</span>
                            <small class="char-counter" id="descCounter" data-min="15">0 / 15 mínimo</small>
                        </label>
                        <textarea class="<?= fieldClass($errors, 'description') ?>" id="description" name="description" rows="4" minlength="15" maxlength="500" required><?= e($formData['description']) ?></textarea>
                        <?= fieldError($errors, 'description') ?>
                    </div>

                    <button class="btn btn-primary w-100 mt-2" type="submit">
                        <i data-lucide="<?= $isEditing ? 'save' : 'plus' ?>"></i>
                        <?= $isEditing ? 'Guardar cambios' : 'Crear curso' ?>
                    </button>
                </form>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="table-panel fade-up" style="--i:1">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1">Cursos registrados</h2>
                        <p class="text-secondary mb-0 small">Total: <span id="coursesTotal"><?= count($courses) ?></span> cursos.</p>
                    </div>
                    <a class="btn btn-outline-primary align-self-md-start" href="cursos.php">
                        <i data-lucide="external-link"></i> Ver catálogo
                    </a>
                </div>

                <?php if (count($courses) > 0): ?>
                    <div class="search-box mb-3">
                        <i class="search-box__icon" data-lucide="search"></i>
                        <input type="search" class="form-control search-box__input" id="adminTableSearch" placeholder="Buscar curso por nombre o categoría…" autocomplete="off">
                        <button class="search-box__clear" type="button" aria-label="Limpiar búsqueda">
                            <i data-lucide="x" style="width:14px;height:14px;"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (empty($courses)): ?>
                    <div class="empty-state">
                        <svg class="empty-state__illustration" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="14" y="20" width="68" height="58" rx="8" stroke="currentColor" stroke-width="2.5"/>
                            <line x1="14" y1="34" x2="82" y2="34" stroke="currentColor" stroke-width="2.5"/>
                            <circle cx="22" cy="27" r="2" fill="currentColor"/>
                            <circle cx="29" cy="27" r="2" fill="currentColor"/>
                            <line x1="28" y1="50" x2="68" y2="50" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="28" y1="60" x2="58" y2="60" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                        <h3 class="empty-state__title">Aún no hay cursos</h3>
                        <p class="empty-state__message">Crea tu primer curso usando el formulario a la izquierda. Aparecerá aquí inmediatamente.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive table-responsive--cards">
                        <table class="table align-middle" id="adminTable">
                            <thead>
                                <tr>
                                    <th>Curso</th>
                                    <th>Categoría</th>
                                    <th>Nivel</th>
                                    <th>Horas</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courses as $course): ?>
                                    <tr data-search="<?= e(mb_strtolower($course['title'] . ' ' . $course['category'] . ' ' . $course['modality'])) ?>">
                                        <td class="cell-course" data-label="Curso">
                                            <strong><?= e($course['title']) ?></strong>
                                            <span class="d-block small text-secondary"><?= e($course['modality']) ?></span>
                                        </td>
                                        <td data-label="Categoría"><?= e($course['category']) ?></td>
                                        <td data-label="Nivel"><?= e($course['level']) ?></td>
                                        <td data-label="Horas"><?= e($course['duration_hours']) ?></td>
                                        <td class="text-end cell-actions">
                                            <div class="d-inline-flex gap-2">
                                                <a class="btn btn-sm btn-outline-primary" href="admin.php?edit=<?= e($course['id']) ?>" aria-label="Editar curso <?= e($course['title']) ?>">
                                                    <i data-lucide="pencil"></i>
                                                    <span>Editar</span>
                                                </a>
                                                <form method="post" action="admin.php" class="d-inline delete-form" data-course-title="<?= e($course['title']) ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= e($course['id']) ?>">
                                                    <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Eliminar curso <?= e($course['title']) ?>">
                                                        <i data-lucide="trash-2"></i>
                                                        <span>Eliminar</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="empty-state d-none" id="tableEmptyState" style="margin-top:0;">
                        <i data-lucide="search-x" style="width:48px;height:48px;color:var(--ink-300);"></i>
                        <h3 class="empty-state__title">Sin coincidencias</h3>
                        <p class="empty-state__message">Ningún curso coincide con tu búsqueda. Prueba con otro término.</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Counter de descripción
        const descInput = document.getElementById('description');
        const descCounter = document.getElementById('descCounter');
        if (descInput && descCounter && window.UI) {
            window.UI.initCharCounter(descInput, descCounter, { min: 15 });
        }

        // Búsqueda en la tabla admin
        const search = document.getElementById('adminTableSearch');
        const tableBody = document.querySelector('#adminTable tbody');
        const emptyState = document.getElementById('tableEmptyState');
        if (search && tableBody) {
            const rows = Array.from(tableBody.querySelectorAll('tr'));
            const box = search.closest('.search-box');
            const clearBtn = box ? box.querySelector('.search-box__clear') : null;

            const apply = () => {
                const q = search.value.trim().toLowerCase();
                if (box) box.classList.toggle('has-value', q.length > 0);
                let visible = 0;
                rows.forEach((row) => {
                    const haystack = row.dataset.search || '';
                    const match = !q || haystack.includes(q);
                    row.style.display = match ? '' : 'none';
                    if (match) visible += 1;
                });
                if (emptyState) emptyState.classList.toggle('d-none', visible > 0 || !q);
            };

            let timer;
            search.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(apply, 150);
            });
            if (clearBtn) {
                clearBtn.addEventListener('click', () => {
                    search.value = '';
                    apply();
                    search.focus();
                });
            }
        }
    });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
