<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    die('Некорректный идентификатор.');
}

// Проверяем, что запись есть
$stmt = $pdo->prepare("SELECT id, title FROM trainings WHERE id = ?");
$stmt->execute([$id]);
$training = $stmt->fetch();

if (!$training) {
    http_response_code(404);
    include __DIR__ . '/../includes/header.php';
    echo '<h1 class="page-title">Тренировка не найдена</h1>';
    echo '<p><a class="link-green" href="index.php">← К списку</a></p>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Удаляем
$stmt = $pdo->prepare("DELETE FROM trainings WHERE id = ?");
$stmt->execute([$id]);

session_start();
$_SESSION['flash'] = 'Тренировка «' . $training['title'] . '» удалена.';
redirect('index.php');