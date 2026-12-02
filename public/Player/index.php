<?php
require __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';
$pdo = db();
$q = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$whereSql = '';
if ($q !== '') { $whereSql = 'WHERE (t.`first_name` LIKE :q OR t.`last_name` LIKE :q OR t.`position` LIKE :q)'; }
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM `player` t $whereSql");
$sql = "SELECT t.*, r1.`name` AS `fk_team_id` FROM `player` t LEFT JOIN `Team` r1 ON t.`team_id` = r1.`team_id` $whereSql ORDER BY t.`player_id` DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
if ($q !== '') { $countStmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR); $stmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR); }
$countStmt->execute();
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$title = 'player';
require __DIR__ . '/../../src/header.php';
?>
<h1>player (<?= $total ?>)</h1>
<form method="get"><input type="text" name="q" value="<?= h($q) ?>" placeholder="Пошук..."> <button class="btn" type="submit">Знайти</button> <a class="btn" href="create.php">+ Додати</a></form>
<table><thead><tr>
      <th>player_id</th>
      <th>first_name</th>
      <th>last_name</th>
      <th>position</th>
      <th>team_id</th>
      <th>Дії</th>
    </tr></thead><tbody>
<?php foreach ($rows as $row): ?>
    <tr>
      <td><?= h((string)($row['player_id'] ?? $row['player_id'] ?? '')) ?></td>
      <td><?= h((string)($row['first_name'] ?? $row['first_name'] ?? '')) ?></td>
      <td><?= h((string)($row['last_name'] ?? $row['last_name'] ?? '')) ?></td>
      <td><?= h((string)($row['position'] ?? $row['position'] ?? '')) ?></td>
      <td><?= h((string)($row['fk_team_id'] ?? $row['team_id'] ?? '')) ?></td>
      <td><a class="btn light" href="edit.php?id=<?= (int)$row['player_id'] ?>">Редагувати</a> <form class="inline" method="post" action="delete.php" onsubmit="return confirm('Видалити запис?');"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['player_id'] ?>"><button class="btn danger" type="submit">Видалити</button></form></td>
    </tr>
<?php endforeach; ?>
</tbody></table>
<?php if ($pages > 1): ?><div class="pager"><?php for ($p=1; $p<=$pages; $p++): ?><a href="?q=<?= urlencode($q) ?>&page=<?= $p ?>">[<?= $p ?>]</a> <?php endfor; ?></div><?php endif; ?>
</main></body></html>
