<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pageTitle = 'Редактировать тренировку';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    die('Некорректный идентификатор.');
}

$stmt = $pdo->prepare("SELECT * FROM trainings WHERE id = ?");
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

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

$errors = [];
$old = $training;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'trainer' => trim($_POST['trainer'] ?? ''),
        'duration_min' => trim($_POST['duration_min'] ?? ''),
        'level' => $_POST['level'] ?? '',
        'category_id' => $_POST['category_id'] ?? ''
    ];

    $errors = validateTraining($old);

    if (!isset($errors['category_id'])) {
        $check = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
        $check->execute([(int)$old['category_id']]);
        if (!$check->fetch()) {
            $errors['category_id'] = 'Такого направления не существует.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE trainings
            SET title = :title,
                description = :description,
                trainer = :trainer,
                duration_min = :duration_min,
                level = :level,
                category_id = :category_id
            WHERE id = :id
        ");
        $stmt->execute([
            ':title' => $old['title'],
            ':description' => $old['description'],
            ':trainer' => $old['trainer'],
            ':duration_min' => (int)$old['duration_min'],
            ':level' => $old['level'],
            ':category_id' => (int)$old['category_id'],
            ':id' => $id,
        ]);

        session_start();
        $_SESSION['flash'] = 'Тренировка обновлена.';
        redirect('index.php');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Редактировать тренировку</h1>
<p class="page-subtitle"><a class="link-green" href="index.php">← Назад к списку</a></p>

<?php if ($errors): ?>
  <div class="form-error-box">Проверьте поля формы — есть ошибки.</div>
<?php endif; ?>

<form class="auth-form" method="post" action="edit.php?id=<?= (int)$id ?>" novalidate>

  <div class="auth-form__field <?= isset($errors['title']) ? 'has-error' : '' ?>">
    <label for="title">Название</label>
    <input type="text" id="title" name="title" value="<?= e($old['title']) ?>">
    <span class="field-error"><?= e($errors['title'] ?? '') ?></span>
  </div>

  <div class="auth-form__field <?= isset($errors['description']) ? 'has-error' : '' ?>">
    <label for="description">Описание</label>
    <textarea id="description" name="description" rows="3"><?= e($old['description']) ?></textarea>
    <span class="field-error"><?= e($errors['description'] ?? '') ?></span>
  </div>

  <div class="auth-form__field <?= isset($errors['trainer']) ? 'has-error' : '' ?>">
    <label for="trainer">Тренер</label>
    <input type="text" id="trainer" name="trainer" value="<?= e($old['trainer']) ?>">
    <span class="field-error"><?= e($errors['trainer'] ?? '') ?></span>
  </div>

  <div class="auth-form__field <?= isset($errors['duration_min']) ? 'has-error' : '' ?>">
    <label for="duration_min">Длительность, мин</label>
    <input type="number" id="duration_min" name="duration_min" value="<?= e($old['duration_min']) ?>" min="10" max="300">
    <span class="field-error"><?= e($errors['duration_min'] ?? '') ?></span>
  </div>

  <div class="auth-form__field <?= isset($errors['level']) ? 'has-error' : '' ?>">
    <label for="level">Уровень</label>
    <select id="level" name="level">
      <option value="начальный" <?= $old['level'] === 'начальный' ? 'selected' : '' ?>>Начальный</option>
      <option value="средний"   <?= $old['level'] === 'средний'   ? 'selected' : '' ?>>Средний</option>
      <option value="продвинутый" <?= $old['level'] === 'продвинутый' ? 'selected' : '' ?>>Продвинутый</option>
    </select>
    <span class="field-error"><?= e($errors['level'] ?? '') ?></span>
  </div>

  <div class="auth-form__field <?= isset($errors['category_id']) ? 'has-error' : '' ?>">
    <label for="category_id">Направление</label>
    <select id="category_id" name="category_id">
      <option value="">— выберите —</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (string)$old['category_id'] === (string)$c['id'] ? 'selected' : '' ?>>
          <?= e($c['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <span class="field-error"><?= e($errors['category_id'] ?? '') ?></span>
  </div>

  <button type="submit" class="btn btn--primary btn--full">Сохранить изменения</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>