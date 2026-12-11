<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
requireLogin();

// Удаление своей записи (DELETE)
if (isset($_GET['cancel_id'])) {
    $cancel_id = (int)$_GET['cancel_id'];
    // ВАЖНО: Удаляем только если запись принадлежит текущему пользователю
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$cancel_id, $_SESSION['user_id']]);
    $_SESSION['flash'] = 'Запись отменена.';
    redirect('profile.php');
}

// Получение своих записей (READ)
$stmt = $pdo->prepare("
    SELECT b.id, b.status, b.created_at, t.title, t.trainer 
    FROM bookings b 
    JOIN trainings t ON t.id = b.training_id 
    WHERE b.user_id = ? 
    ORDER BY b.id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

$pageTitle = 'Мои записи';
include 'includes/header.php';
?>

<h1 class="page-title">Мои записи</h1>

<?php if (isset($_SESSION['flash'])): ?>
    <p class="form-success"><?= e($_SESSION['flash']) ?></p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<?php if (empty($bookings)): ?>
    <p class="catalog-empty">У вас пока нет записей. <a href="catalog.php">Перейти в каталог</a></p>
<?php else: ?>
    <div class="bookings-grid">
        <?php foreach ($bookings as $b): ?>
            <div class="booking-card">
                <h3><?= e($b['title']) ?></h3>
                <p>Тренер: <?= e($b['trainer']) ?></p>
                <p>Статус: 
                    <span class="status-badge status-<?= e($b['status']) ?>">
                        <?= e($b['status']) ?>
                    </span>
                </p>
                <p><small>Дата записи: <?= e($b['created_at']) ?></small></p>
                <a href="profile.php?cancel_id=<?= $b['id'] ?>" 
                   class="link-danger" 
                   onclick="return confirm('Отменить запись?')">Отменить</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>