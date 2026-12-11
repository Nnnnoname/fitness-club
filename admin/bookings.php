<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
requireAdmin(); // Только для админа!

// Смена статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $allowed = ['new', 'confirmed', 'done'];
    if (in_array($_POST['status'], $allowed)) {
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$_POST['status'], (int)$_POST['booking_id']]);
    }
    redirect('bookings.php');
}

// Получаем все записи всех пользователей
$stmt = $pdo->query("
    SELECT b.id, b.status, u.fullname, u.email, t.title 
    FROM bookings b 
    JOIN users u ON u.id = b.user_id 
    JOIN trainings t ON t.id = b.training_id 
    ORDER BY b.id DESC
");
$bookings = $stmt->fetchAll();
include '../includes/header.php';
?>
<h1>Все записи пользователей</h1>
<table class="admin-table">
    <tr><th>ID</th><th>Пользователь</th><th>Тренировка</th><th>Статус</th><th>Действие</th></tr>
    <?php foreach ($bookings as $b): ?>
    <tr>
        <td><?= $b['id'] ?></td>
        <td><?= e($b['fullname']) ?><br><small><?= e($b['email']) ?></small></td>
        <td><?= e($b['title']) ?></td>
        <td><?= e($b['status']) ?></td>
        <td>
            <form method="POST" style="display:flex; gap:5px;">
                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                <select name="status">
                    <option value="new" <?= $b['status']=='new'?'selected':'' ?>>Новая</option>
                    <option value="confirmed" <?= $b['status']=='confirmed'?'selected':'' ?>>Подтверждена</option>
                    <option value="done" <?= $b['status']=='done'?'selected':'' ?>>Завершена</option>
                </select>
                <button type="submit" class="btn btn--primary">OK</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>