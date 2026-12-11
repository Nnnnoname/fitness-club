<?php
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Импульс') ?></title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <header class="site-header">
    <a class="logo" href="../index.html">Импульс</a>

    <button class="nav-toggle" id="nav-toggle" aria-label="Открыть меню" aria-expanded="false">
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
    </button>

    <nav class="site-nav" id="site-nav">
      <a href="../index.html" class="site-nav__link">Главная</a>
      <a href="../catalog.html" class="site-nav__link">Тренировки (статика)</a>
      <a href="index.php" class="site-nav__link is-active">Управление</a>
    </nav>
  </header>

  <main>