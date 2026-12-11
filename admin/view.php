<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pageTitle = 'Тренировка';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    die('Некорректный идентификатор тренировки.');
}

$stmt = $pdo->prepare("
    SELECT t.*, c.name AS category_name
    FROM trainings t
    JOIN categories c ON c.id = t.category_id
    WHERE t.id = ?
");
$stmt->execute([$id]);
$training = $stmt->fetch();

if (!$training) {
    http_response_code(404);
    include __DIR__ . '/../includes/header.php';
    echo '<h1 class="page-title">Тренировка не найдена</h1>';
    echo '<p class="catalog-empty">Записи с таким ID не существует.</p>';
    echo '<p><a class="link-green" href="index.php">← Вернуться к списку</a></p>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

include __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title"><?= e($training['title']) ?></h1>
<p class="page-subtitle"><a class="link-green" href="index.php">← К списку</a></p>

<article class="view-card">
  <dl class="view-card__list">
    <dt>ID</dt><dd><?= (int)$training['id'] ?></dd>
    <dt>Направление</dt><dd><?= e($training['category_name']) ?></dd>
    <dt>Тренер</dt><dd><?= e($training['trainer']) ?></dd>
    <dt>Длительность</dt><dd><?= (int)$training['duration_min'] ?> мин</dd>
    <dt>Уровень</dt><dd><?= e($training['level']) ?></dd>
    <dt>Описание</dt><dd><?= nl2br(e($training['description'])) ?></dd>
    <dt>Добавлено</dt><dd><?= e($training['created_at']) ?></dd>
  </dl>
</article>

<p class="view-actions">
  <a class="btn btn--primary" href="edit.php?id=<?= (int)$training['id'] ?>">Редактировать</a>
  <a class="btn btn--danger" href="delete.php?id=<?= (int)$training['id'] ?>"
     onclick="return confirm('Удалить тренировку?')">Удалить</a>
</p>

<?php include __DIR__ . '/../includes/footer.php'; ?>