<?php
require __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';
$pdo = db();
$opt_team_id = $pdo->query("SELECT `team_id` AS id, `name` AS lbl FROM `Team` ORDER BY 2 ASC")->fetchAll(PDO::FETCH_ASSOC);
$data = ['first_name' => '', 'last_name' => '', 'position' => '', 'team_id' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data['first_name'] = trim((string)($_POST['first_name'] ?? ''));
    $data['last_name'] = trim((string)($_POST['last_name'] ?? ''));
    $data['position'] = trim((string)($_POST['position'] ?? ''));
    $data['team_id'] = ($_POST['team_id'] ?? '') === '' ? null : (int)$_POST['team_id'];
    
    if (!$errors) {
        try {
            $stmt = $pdo->prepare("INSERT INTO `player` (`first_name`, `last_name`, `position`, `team_id`) VALUES (:first_name, :last_name, :position, :team_id)");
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
$title = 'Додати запис ? player';
require __DIR__ . '/../../src/header.php';
?>
<h1>Додати запис (player)</h1>
<?php if (!empty($errors['_db'])): ?><div class="flash err"><?= h($errors['_db']) ?></div><?php endif; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <label>first_name</label><input type="text" name="first_name" value="<?= h((string)($data['first_name'] ?? '')) ?>"><?php if (!empty($errors['first_name'])): ?><div class="err-text"><?= h($errors['first_name']) ?></div><?php endif; ?>
  <label>last_name</label><input type="text" name="last_name" value="<?= h((string)($data['last_name'] ?? '')) ?>"><?php if (!empty($errors['last_name'])): ?><div class="err-text"><?= h($errors['last_name']) ?></div><?php endif; ?>
  <label>position</label><input type="text" name="position" value="<?= h((string)($data['position'] ?? '')) ?>"><?php if (!empty($errors['position'])): ?><div class="err-text"><?= h($errors['position']) ?></div><?php endif; ?>
  <label>team_id</label><select name="team_id"><option value="">--</option><?php foreach ($opt_team_id as $o): ?><option value="<?= (int)$o['id'] ?>" <?= ((string)($data['team_id'] ?? '') === (string)$o['id']) ? 'selected' : '' ?>><?= h((string)$o['lbl']) ?></option><?php endforeach; ?></select><?php if (!empty($errors['team_id'])): ?><div class="err-text"><?= h($errors['team_id']) ?></div><?php endif; ?>
  <br><button class="btn" type="submit">Зберегти</button> <a class="btn light" href="index.php">Назад</a>
</form></main></body></html>
