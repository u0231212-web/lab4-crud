<?php
declare(strict_types=1);
require __DIR__ . '/../../src/db.php';
require __DIR__ . '/../../src/helpers.php';

$courses = db()->query(
    'SELECT c.id, c.title, c.credits, c.semester, t.full_name AS teacher
       FROM courses c LEFT JOIN teachers t ON t.id = c.teacher_id
      ORDER BY c.semester, c.title'
)->fetchAll();

$title = 'Дисципліни';
require __DIR__ . '/../../src/header.php';
?>
<h1>Дисципліни (<?= count($courses) ?>)</h1>
<p><a class="btn light" href="form.php">+ Додати дисципліну</a></p>
<table>
  <tr><th>ID</th><th>Назва</th><th>Кредити</th><th>Семестр</th><th>Викладач</th><th>Дії</th></tr>
  <?php foreach ($courses as $c): ?>
  <tr>
    <td><?= (int)$c['id'] ?></td><td><?= h($c['title']) ?></td>
    <td><?= (int)$c['credits'] ?></td><td><?= (int)$c['semester'] ?></td>
    <td><?= h($c['teacher'] ?? '—') ?></td>
    <td>
      <a class="btn light" href="form.php?id=<?= (int)$c['id'] ?>">Редагувати</a>
      <form class="inline" method="post" action="delete.php" onsubmit="return confirm('Видалити?')">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <button class="btn danger">Видалити</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../../src/footer.php'; ?>
