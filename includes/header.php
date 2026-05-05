<?php
$pageTitle = $pageTitle ?? 'Academia Cursos';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4f46e5">
    <title><?= e($pageTitle) ?> | Academia Cursos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/animations.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top" id="siteNav">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span class="navbar-brand__mark" aria-hidden="true">
                    <i data-lucide="graduation-cap" style="width:16px;height:16px;color:#fff;"></i>
                </span>
                Academia Cursos
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Abrir navegacion">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'inicio' ? 'active' : '' ?>" <?= $activePage === 'inicio' ? 'aria-current="page"' : '' ?> href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'cursos' ? 'active' : '' ?>" <?= $activePage === 'cursos' ? 'aria-current="page"' : '' ?> href="cursos.php">Cursos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'admin' ? 'active' : '' ?>" <?= $activePage === 'admin' ? 'aria-current="page"' : '' ?> href="admin.php">Administración</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main>
