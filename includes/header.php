<?php
// $pageTitle задаётся перед include
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Импульс') ?></title>
  <link rel="stylesheet" href="/fitness-club/css/style.css">
</head>
<body>

  <header class="site-header">
    <a class="logo" href="/fitness-club/index.php">Импульс</a>

    <button class="nav-toggle" id="nav-toggle" aria-label="Открыть меню" aria-expanded="false">
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
    </button>

    <nav class="site-nav" id="site-nav">
      <a href="/fitness-club/index.php" class="site-nav__link">Главная</a>
      <a href="/fitness-club/catalog.php" class="site-nav__link">Тренировки</a>
      
      <?php if (isset($_SESSION['user_id'])): ?>
        <span class="site-nav__link" style="color: var(--color-lime);">Привет, <?= e($_SESSION['user_name']) ?>!</span>
        <a href="/fitness-club/profile.php" class="site-nav__link">Мои записи</a>
        
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="/fitness-club/admin/index.php" class="site-nav__link">Админка</a>
        <?php endif; ?>
        
        <a href="/fitness-club/logout.php" class="site-nav__link">Выйти</a>
      <?php else: ?>
        <a href="/fitness-club/login.php" class="site-nav__link">Вход</a>
        <a href="/fitness-club/register.php" class="site-nav__link">Регистрация</a>
      <?php endif; ?>
    </nav>
  </header>

  <main>