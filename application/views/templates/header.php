<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html_escape($title) ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
  <nav>
    <a href="<?= site_url('courses') ?>">Cursos</a>
    <a href="<?= site_url('courses/create') ?>">Crear curso</a>
  </nav>
  <main>
