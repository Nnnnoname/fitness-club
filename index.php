<?php 
session_start(); 
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'Импульс — фитнес-клуб';
include 'includes/header.php';
?>

<main>
    <section class="hero">
        <h1 class="hero__title">Фитнес-клуб «Импульс»</h1>
        <p class="hero__text">
            Групповые и персональные тренировки для любого уровня подготовки.
            Выберите направление и начните заниматься уже сегодня.
        </p>
        <a class="btn btn--primary" href="catalog.php">Смотреть тренировки</a>
    </section>

    <section class="features">
        <h2 class="section-title">Почему «Импульс»</h2>
        <div class="features__grid">
            <article class="feature-card">
                <h3 class="feature-card__title">Опытные тренеры</h3>
                <p class="feature-card__text">Каждое направление ведёт сертифицированный специалист.</p>
            </article>
            <article class="feature-card">
                <h3 class="feature-card__title">Удобное расписание</h3>
                <p class="feature-card__text">Утренние, дневные и вечерние группы — под ваш график.</p>
            </article>
            <article class="feature-card">
                <h3 class="feature-card__title">Личный кабинет</h3>
                <p class="feature-card__text">Записывайтесь на тренировки и следите за прогрессом.</p>
            </article>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>