<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
session_start();
if (isset($_SESSION['user_id'])) redirect('index.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($fullname === '') $errors['fullname'] = 'Введите ФИО';
    if (strlen($login) < 3) $errors['login'] = 'Логин от 3 символов';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Некорректный email';
    if (strlen($password) < 8) $errors['password'] = 'Пароль от 8 символов';
    if ($password !== $confirm) $errors['confirm'] = 'Пароли не совпадают';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
        $stmt->execute([$login, $email]);
        if ($stmt->fetch()) {
            $errors['login'] = 'Логин или email уже заняты';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (fullname, login, email, password_hash) VALUES (?, ?, ?, ?)");
        $stmt->execute([$fullname, $login, $email, $hash]);
        redirect('login.php?registered=1');
    }
}
$pageTitle = 'Регистрация — Импульс';
include 'includes/header.php';
?>

<main class="auth-page">
    <section class="auth-form">
        <h1 class="auth-form__title">Регистрация</h1>
        <p class="auth-form__subtitle">Создайте аккаунт.</p>

        <form method="POST" action="register.php">
            <div class="auth-form__field <?= isset($errors['fullname']) ? 'has-error' : '' ?>">
                <label for="fullname">ФИО</label>
                <input type="text" id="fullname" name="fullname" value="<?= e($_POST['fullname'] ?? '') ?>">
                <span class="field-error"><?= e($errors['fullname'] ?? '') ?></span>
            </div>
            <div class="auth-form__field <?= isset($errors['login']) ? 'has-error' : '' ?>">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login" value="<?= e($_POST['login'] ?? '') ?>">
                <span class="field-error"><?= e($errors['login'] ?? '') ?></span>
            </div>
            <div class="auth-form__field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>">
                <span class="field-error"><?= e($errors['email'] ?? '') ?></span>
            </div>
            <div class="auth-form__field <?= isset($errors['password']) ? 'has-error' : '' ?>">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password">
                <span class="field-error"><?= e($errors['password'] ?? '') ?></span>
            </div>
            <div class="auth-form__field <?= isset($errors['confirm']) ? 'has-error' : '' ?>">
                <label for="confirm">Повтор пароля</label>
                <input type="password" id="confirm" name="confirm">
                <span class="field-error"><?= e($errors['confirm'] ?? '') ?></span>
            </div>
            <button type="submit" class="btn btn--primary btn--full">Зарегистрироваться</button>
            <p class="auth-form__note">Уже есть аккаунт? <a href="login.php">Войти</a></p>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>