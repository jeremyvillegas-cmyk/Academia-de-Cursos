<?php
declare(strict_types=1);

$databaseDirectory = __DIR__ . '/../database';
$databasePath = $databaseDirectory . '/cursos.sqlite';

if (!is_dir($databaseDirectory)) {
    mkdir($databaseDirectory, 0775, true);
}

// SQLite necesita permisos de escritura sobre el directorio (para crear archivos
// journal/WAL temporales) y sobre el archivo .sqlite. En XAMPP el servidor corre
// como `daemon` y a menudo el directorio queda con 755 / archivo con 644, lo que
// rompe INSERT/UPDATE/DELETE silenciosamente con HTTP 500.
if (!is_writable($databaseDirectory) || (file_exists($databasePath) && !is_writable($databasePath))) {
    http_response_code(500);
    exit(
        '<h1>Permisos insuficientes en la base de datos</h1>'
        . '<p>El servidor no puede escribir en <code>' . htmlspecialchars($databaseDirectory, ENT_QUOTES, 'UTF-8') . '</code>.</p>'
        . '<p>Ejecuta en una terminal:</p>'
        . '<pre>chmod 777 ' . htmlspecialchars($databaseDirectory, ENT_QUOTES, 'UTF-8') . "\n"
        . 'chmod 666 ' . htmlspecialchars($databasePath, ENT_QUOTES, 'UTF-8') . '</pre>'
    );
}

try {
    $pdo = new PDO('sqlite:' . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $exception) {
    exit('Error al conectar con la base de datos: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8'));
}

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS courses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        category TEXT NOT NULL,
        level TEXT NOT NULL,
        duration_hours INTEGER NOT NULL,
        modality TEXT NOT NULL,
        description TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )'
);

$courseCount = (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();

if ($courseCount === 0) {
    $seedCourses = [
        [
            'Desarrollo Web desde Cero',
            'Programacion',
            'Principiante',
            28,
            'En linea',
            'Aprende HTML5, CSS, Bootstrap y JavaScript creando paginas modernas y responsivas.',
        ],
        [
            'Bases de Datos con SQLite',
            'Datos',
            'Intermedio',
            18,
            'Presencial',
            'Construye bases de datos ligeras, realiza consultas SQL y conecta tus datos con PHP.',
        ],
        [
            'Diseno UX para Sitios Web',
            'Diseno',
            'Principiante',
            16,
            'Hibrido',
            'Organiza contenido, jerarquia visual y componentes para crear experiencias faciles de usar.',
        ],
        [
            'JavaScript Interactivo',
            'Programacion',
            'Intermedio',
            24,
            'En linea',
            'Manipula el DOM, valida formularios y agrega interacciones dinamicas a tus proyectos.',
        ],
    ];

    $statement = $pdo->prepare(
        'INSERT INTO courses (title, category, level, duration_hours, modality, description)
         VALUES (:title, :category, :level, :duration_hours, :modality, :description)'
    );

    foreach ($seedCourses as $course) {
        $statement->execute([
            ':title' => $course[0],
            ':category' => $course[1],
            ':level' => $course[2],
            ':duration_hours' => $course[3],
            ':modality' => $course[4],
            ':description' => $course[5],
        ]);
    }
}

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function getCourses(PDO $pdo): array
{
    $statement = $pdo->query('SELECT * FROM courses ORDER BY created_at DESC, id DESC');
    return $statement->fetchAll();
}

function getCourseById(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare('SELECT * FROM courses WHERE id = :id');
    $statement->execute([':id' => $id]);
    $course = $statement->fetch();

    return $course ?: null;
}

function getDistinctValues(PDO $pdo, string $column): array
{
    $allowedColumns = ['category', 'level', 'modality'];

    if (!in_array($column, $allowedColumns, true)) {
        return [];
    }

    $statement = $pdo->query("SELECT DISTINCT {$column} FROM courses ORDER BY {$column} ASC");
    return array_column($statement->fetchAll(), $column);
}
