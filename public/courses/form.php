<?php
declare(strict_types=1);
require __DIR__ . '/../../src/db.php';
require __DIR__ . '/../../src/helpers.php';

// Одна форма на створення й редагування: є ?id -> UPDATE, немає -> INSERT
$id   = (int)($_GET['id'] ?? 0);
$data = ['title' => '', 'credits' => '', 'semester' => '', 'teacher_id' => ''];
if ($id) {
    $st = db()->prepare('SELECT title, credits, semester, teacher_id FROM courses WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch() or exit(http_response_code(404) ?: 'Не знайдено');
    $data = array_map('strval', $row);
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($data as $k => $_) { $data[$k] = trim((string)($_POST[$k] ?? '')); }
    if ($data['title'] === '' || mb_strlen($data['title']) > 150) $errors['title'] = 'Вкажіть назву.';
    if (!ctype_digit($data['credits'])  || $data['credits']  < 1 || $data['credits']  > 10) $errors['credits']  = 'Кредити: 1–10.';
    if (!ctype_digit($data['semester']) || $data['semester'] < 1 || $data['semester'] > 8)  $errors['semester'] = 'Семестр: 1–8.';

    if (!$errors) {
        $params = [$data['title'], (int)$data['credits'], (int)$data['semester'], $data['teacher_id'] === '' ? null : (int)$data['teacher_id']];
        if ($id) {
            $sql = 'UPDATE courses SET title=?, credits=?, semester=?, teacher_id=? WHERE id=?';
            $params[] = $id;
        } else {
            $sql = 'INSERT INTO courses (title, credits, semester, teacher_id) VALUES (?,?,?,?)';
        }
        db()->prepare($sql)->execute($params);
        flash('ok', $id ? 'Дисципліну оновлено.' : 'Дисципліну додано.');
        redirect('index.php');
    }
}
$teachers = db()->query('SELECT id, full_name FROM teachers ORDER BY full_name')->fetchAll();
$title = $id ? 'Редагування дисципліни' : 'Нова дисципліна';
require __DIR__ . '/../../src/header.php';
?>
<h1><?= h($title) ?></h1>
<form method="post" novalidate>
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <label>Назва</label><input name="title" value="<?= h($data['title']) ?>">
  <?php if (isset($errors['title'])): ?><div class="err-text"><?= h($errors['title']) ?></div><?php endif; ?>
  <label>Кредити (1–10)</label><input name="credits" value="<?= h($data['credits']) ?>">
  <?php if (isset($errors['credits'])): ?><div class="err-text"><?= h($errors['credits']) ?></div><?php endif; ?>
  <label>Семестр (1–8)</label><input name="semester" value="<?= h($data['semester']) ?>">
  <?php if (isset($errors['semester'])): ?><div class="err-text"><?= h($errors['semester']) ?></div><?php endif; ?>
  <label>Викладач</label>
  <select name="teacher_id"><option value="">— не призначено —</option>
    <?php foreach ($teachers as $t): ?>
      <option value="<?= (int)$t['id'] ?>" <?= (string)$t['id'] === $data['teacher_id'] ? 'selected' : '' ?>><?= h($t['full_name']) ?></option>
    <?php endforeach; ?>
  </select>
  <p style="margin-top:18px"><button class="btn">Зберегти</button> <a class="btn light" href="index.php">Скасувати</a></p>
</form>
<?php require __DIR__ . '/../../src/footer.php'; ?>
