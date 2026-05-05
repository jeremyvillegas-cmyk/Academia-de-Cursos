<?php
require __DIR__ . '/includes/db.php';

$pageTitle = 'Administracion';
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
    return trim($value);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $statement = $pdo->prepare('DELETE FROM courses WHERE id = :id');
            $statement->execute([':id' => $id]);
            redirectToAdmin('deleted');
        }

        $errors[] = 'No se pudo identificar el curso para eliminar.';
    }

    if ($action === 'create' || $action === 'update') {
        $formData = [
            'id' => cleanInput($_POST['id'] ?? ''),
            'title' => cleanInput($_POST['title'] ?? ''),
            'category' => cleanInput($_POST['category'] ?? ''),
            'level' => cleanInput($_POST['level'] ?? ''),
            'duration_hours' => cleanInput($_POST['duration_hours'] ?? ''),
            'modality' => cleanInput($_POST['modality'] ?? ''),
            'description' => cleanInput($_POST['description'] ?? ''),
        ];

        if ($formData['title'] === '') {
            $errors[] = 'El nombre del curso es obligatorio.';
        }

        if ($formData['category'] === '') {
            $errors[] = 'La categoria es obligatoria.';
        }

        if ($formData['level'] === '') {
            $errors[] = 'Selecciona un nivel.';
        }

        if (!filter_var($formData['duration_hours'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $errors[] = 'La duracion debe ser un numero entero mayor a cero.';
        }

        if ($formData['modality'] === '') {
            $errors[] = 'Selecciona una modalidad.';
        }

        if (strlen($formData['description']) < 15) {
            $errors[] = 'La descripcion debe tener al menos 15 caracteres.';
        }

        if ($action === 'update' && !filter_var($formData['id'], FILTER_VALIDATE_INT)) {
            $errors[] = 'No se pudo identificar el curso para actualizar.';
        }

        if (!$errors) {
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
        $errors[] = 'El curso solicitado no existe.';
    }
}

$courses = getCourses($pdo);
$isEditing = $formData['id'] !== '';
$status = $_GET['status'] ?? '';

require __DIR__ . '/includes/header.php';
?>

<section class="page-heading py-5">
    <div class="container">
        <p class="text-uppercase small fw-bold text-primary mb-2">Panel administrativo</p>
        <h1 class="display-6 fw-bold mb-3">Gestion de cursos</h1>
        <p class="lead text-secondary mb-0">Crea, consulta, actualiza y elimina cursos guardados en SQLite.</p>
    </div>
</section>

<section class="container pb-5">
    <?php if (isset($statusMessages[$status])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= e($statusMessages[$status]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Revisa el formulario:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <section class="form-panel">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1"><?= $isEditing ? 'Editar curso' : 'Crear curso' ?></h2>
                        <p class="text-secondary mb-0">Completa los datos del curso.</p>
                    </div>
                    <?php if ($isEditing): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="admin.php">Cancelar</a>
                    <?php endif; ?>
                </div>

                <form class="needs-validation course-form" method="post" action="admin.php" novalidate>
                    <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
                    <input type="hidden" name="id" value="<?= e($formData['id']) ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="title">Nombre del curso</label>
                        <input class="form-control" type="text" id="title" name="title" value="<?= e($formData['title']) ?>" required>
                        <div class="invalid-feedback">Escribe el nombre del curso.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="category">Categoria</label>
                            <input class="form-control" type="text" id="category" name="category" value="<?= e($formData['category']) ?>" required>
                            <div class="invalid-feedback">Escribe una categoria.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="duration_hours">Duracion</label>
                            <input class="form-control" type="number" id="duration_hours" name="duration_hours" min="1" value="<?= e($formData['duration_hours']) ?>" required>
                            <div class="invalid-feedback">Agrega horas validas.</div>
                        </div>
                    </div>

                    <div class="row g-3 mt-0">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="level">Nivel</label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="">Seleccionar</option>
                                <?php foreach (['Principiante', 'Intermedio', 'Avanzado'] as $level): ?>
                                    <option value="<?= e($level) ?>" <?= $formData['level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Selecciona un nivel.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="modality">Modalidad</label>
                            <select class="form-select" id="modality" name="modality" required>
                                <option value="">Seleccionar</option>
                                <?php foreach (['En linea', 'Presencial', 'Hibrido'] as $modality): ?>
                                    <option value="<?= e($modality) ?>" <?= $formData['modality'] === $modality ? 'selected' : '' ?>><?= e($modality) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Selecciona una modalidad.</div>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label fw-semibold" for="description">Descripcion</label>
                        <textarea class="form-control" id="description" name="description" rows="4" minlength="15" required><?= e($formData['description']) ?></textarea>
                        <div class="invalid-feedback">La descripcion debe tener al menos 15 caracteres.</div>
                    </div>

                    <button class="btn btn-primary w-100" type="submit"><?= $isEditing ? 'Guardar cambios' : 'Crear curso' ?></button>
                </form>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="table-panel">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1">Cursos registrados</h2>
                        <p class="text-secondary mb-0">Total: <?= count($courses) ?> cursos.</p>
                    </div>
                    <a class="btn btn-outline-primary align-self-md-start" href="cursos.php">Ver catalogo</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Curso</th>
                                <th>Categoria</th>
                                <th>Nivel</th>
                                <th>Horas</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($course['title']) ?></strong>
                                        <span class="d-block small text-secondary"><?= e($course['modality']) ?></span>
                                    </td>
                                    <td><?= e($course['category']) ?></td>
                                    <td><?= e($course['level']) ?></td>
                                    <td><?= e($course['duration_hours']) ?></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a class="btn btn-sm btn-outline-primary" href="admin.php?edit=<?= e($course['id']) ?>">Editar</a>
                                            <form method="post" action="admin.php" class="d-inline delete-form">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= e($course['id']) ?>">
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
