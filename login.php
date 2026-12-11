<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
session_start();
if (isset($_SESSION['user_id'])) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ? OR email = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] === 'admin') redirect('admin/index.php');
            else redirect('profile.php');
        } else {
            $error = 'Неверный логин или пароль';
        }
    }
}
$pageTitle = 'Вход — Импульс';
include 'includes/header.php';
?>

<main class="auth-page">
    <section class="auth-form">
        <h1 class="auth-form__title">Вход</h1>
        <p class="auth-form__subtitle">Войдите в личный кабинет.</p>

        <?php if (isset($_GET['registered'])): ?>
            <p class="form-success">Регистрация прошла успешно! Теперь войдите.</p>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="form-error-box"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="auth-form__field">
                <label for="login">Логин или Email</label>
                <input type="text" id="login" name="login" required>
            </div>
            <div class="auth-form__field">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn--primary btn--full">Войти</button>
            <p class="auth-form__note">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>