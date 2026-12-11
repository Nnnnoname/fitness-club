<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['training_id'])) {
    $training_id = (int)$_POST['training_id'];
    $user_id = $_SESSION['user_id'];

    // Проверяем, не записан ли уже (не считая завершенных)
    $stmt = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND training_id = ? AND status != 'done'");
    $stmt->execute([$user_id, $training_id]);
    
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, training_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $training_id]);
        $_SESSION['flash'] = 'Вы успешно записались на тренировку!';
    } else {
        $_SESSION['flash'] = 'Вы уже записаны на эту тренировку.';
    }
}

redirect('profile.php');