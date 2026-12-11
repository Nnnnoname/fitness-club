<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function validateTraining(array $data): array
{
    $errors = [];

    $title = trim($data['title'] ?? '');
    if ($title === '') {
        $errors['title'] = 'Укажите название тренировки.';
    } elseif (mb_strlen($title) < 3) {
        $errors['title'] = 'Название должно быть не короче 3 символов.';
    } elseif (mb_strlen($title) > 150) {
        $errors['title'] = 'Название слишком длинное (макс. 150).';
    }

    $description = trim($data['description'] ?? '');
    if ($description === '') {
        $errors['description'] = 'Добавьте описание.';
    } elseif (mb_strlen($description) < 10) {
        $errors['description'] = 'Описание должно быть не короче 10 символов.';
    }

    $trainer = trim($data['trainer'] ?? '');
    if ($trainer === '') {
        $errors['trainer'] = 'Укажите тренера.';
    } elseif (mb_strlen($trainer) > 100) {
        $errors['trainer'] = 'Имя тренера слишком длинное.';
    }

    $duration = filter_var($data['duration_min'] ?? '', FILTER_VALIDATE_INT);
    if ($duration === false) {
        $errors['duration_min'] = 'Длительность должна быть числом.';
    } elseif ($duration < 10 || $duration > 300) {
        $errors['duration_min'] = 'Длительность должна быть от 10 до 300 минут.';
    }

    $allowedLevels = ['начальный', 'средний', 'продвинутый'];
    $level = $data['level'] ?? '';
    if (!in_array($level, $allowedLevels, true)) {
        $errors['level'] = 'Выберите корректный уровень.';
    }

    $categoryId = filter_var($data['category_id'] ?? '', FILTER_VALIDATE_INT);
    if ($categoryId === false || $categoryId <= 0) {
        $errors['category_id'] = 'Выберите направление.';
    }

    return $errors;
}

function requireLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function requireAdmin() {
    requireLogin();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        die('Доступ запрещен. Требуются права администратора.');
    }
}