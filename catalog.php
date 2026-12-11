<?php 
session_start(); 
require_once 'config/db.php';
require_once 'includes/functions.php';

// Получаем тренировки из БД
$stmt = $pdo->query("SELECT t.*, c.name AS category_name FROM trainings t JOIN categories c ON c.id = t.category_id");
$trainings = $stmt->fetchAll();

$pageTitle = 'Тренировки — Импульс';
include 'includes/header.php';
?>

<main>
    <h1 class="page-title">Направления тренировок</h1>
    <p class="page-subtitle">Выберите подходящую тренировку и запишитесь.</p>

    <section class="catalog-grid">
        <?php foreach ($trainings as $t): ?>
            <article class="catalog-card">
                <!-- Используем CSS-градиенты вместо фото, чтобы не зависеть от картинок -->
                <div class="catalog-card__cover cover--<?= strtolower($t['category_name']) ?>">
                    <?= mb_substr($t['category_name'], 0, 3) ?>
                </div>
                <div class="catalog-card__body">
                    <h2 class="catalog-card__title"><?= e($t['title']) ?></h2>
                    <p class="catalog-card__desc"><?= e($t['description']) ?></p>
                    <ul class="catalog-card__meta">
                        <li>Уровень: <?= e($t['level']) ?></li>
                        <li>Длительность: <?= (int)$t['duration_min'] ?> мин</li>
                        <li>Тренер: <?= e($t['trainer']) ?></li>
                    </ul>
                    
                    <form method="POST" action="book.php" style="margin-top: 12px;">
                        <input type="hidden" name="training_id" value="<?= (int)$t['id'] ?>">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <button type="submit" class="btn btn--primary btn--full">Записаться</button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn--primary btn--full">Войти, чтобы записаться</a>
                        <?php endif; ?>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>