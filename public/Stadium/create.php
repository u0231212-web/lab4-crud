<?php
require __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';
$pdo = db();
$data = ['name' => '', 'capacity' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data['name'] = trim((string)($_POST['name'] ?? ''));
    $data['capacity'] = ($_POST['capacity'] ?? '') === '' ? null : (int)$_POST['capacity'];
    
    if (!$errors) {
        try {
            $stmt = $pdo->prepare("INSERT INTO `Stadium` (`name`, `capacity`) VALUES (:name, :capacity)");
            $stmt->execute($data);
            flash('ok', 'Запис додано');
            redirect('index.php');
        } catch (PDOException $e) {
            $code = (int)($e->errorInfo[1] ?? 0);
            if ($code === 1062) { $errors['_db'] = 'Запис з таким унікальним значенням вже існує (помилка 1062).'; }
            elseif ($code === 1451 || $code === 1452) { $errors['_db'] = 'Некоректний зв\'язок з іншою таблицею або запис використовується.'; }
            else { $errors['_db'] = 'SQL error ' . $code; }
        }
    }
}
$title = 'Додати запис ? Stadium';
require __DIR__ . '/../../src/header.php';
?>
<h1>Додати запис (Stadium)</h1>
<?php if (!empty($errors['_db'])): ?><div class="flash err"><?= h($errors['_db']) ?></div><?php endif; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <label>name</label><input type="text" name="name" value="<?= h((string)($data['name'] ?? '')) ?>"><?php if (!empty($errors['name'])): ?><div class="err-text"><?= h($errors['name']) ?></div><?php endif; ?>
  <label>capacity</label><input type="number" name="capacity" value="<?= h((string)($data['capacity'] ?? '')) ?>"><?php if (!empty($errors['capacity'])): ?><div class="err-text"><?= h($errors['capacity']) ?></div><?php endif; ?>
  <br><button class="btn" type="submit">Зберегти</button> <a class="btn light" href="index.php">Назад</a>
</form></main></body></html>
