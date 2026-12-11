<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

// session_start() здесь НЕ НУЖЕН, так как requireAdmin() уже запустил сессию

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$pageTitle = 'Управление тренировками';

$stmt = $pdo->query("
    SELECT t.id, t.title, t.trainer, t.duration_min, t.level,
           c.name AS category_name
    FROM trainings t
    JOIN categories c ON c.id = t.category_id
    ORDER BY t.id DESC
");
$trainings = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<section class="page-head">
  <h1 class="page-title">Управление тренировками</h1>
  <a class="btn btn--primary" href="create.php">+ Добавить тренировку</a>
</section>

<?php if ($flash): ?>
  <p class="form-success"><?= e($flash) ?></p>
<?php endif; ?>

<?php if (count($trainings) === 0): ?>
  <p class="catalog-empty">Пока нет ни одной тренировки. Добавьте первую.</p>
<?php else: ?>
  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Название</th>
        <th>Направление</th>
        <th>Тренер</th>
        <th>Мин</th>
        <th>Уровень</th>
        <th>Действия</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($trainings as $t): ?>
        <tr>
          <td><?= (int)$t['id'] ?></td>
          <td><?= e($t['title']) ?></td>
          <td><?= e($t['category_name']) ?></td>
          <td><?= e($t['trainer']) ?></td>
          <td><?= (int)$t['duration_min'] ?></td>
          <td><?= e($t['level']) ?></td>
          <td class="admin-actions">
            <a class="link-green" href="view.php?id=<?= (int)$t['id'] ?>">Просмотр</a>
            <a class="link-green" href="edit.php?id=<?= (int)$t['id'] ?>">Редактировать</a>
            <a class="link-danger" href="delete.php?id=<?= (int)$t['id'] ?>"
               onclick="return confirm('Удалить тренировку?')">Удалить</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>