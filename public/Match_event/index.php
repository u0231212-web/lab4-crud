<?php
require __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';
$pdo = db();
$q = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$whereSql = '';
if ($q !== '') { $whereSql = 'WHERE (t.`event_type` LIKE :q)'; }
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM `Match_event` t $whereSql");
$sql = "SELECT t.*, r1.`match_id` AS `fk_match_id`, r2.`player_id` AS `fk_player_id` FROM `Match_event` t LEFT JOIN `Match` r1 ON t.`match_id` = r1.`match_id`
  LEFT JOIN `player` r2 ON t.`player_id` = r2.`player_id` $whereSql ORDER BY t.`event_id` DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
if ($q !== '') { $countStmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR); $stmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR); }
$countStmt->execute();
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$title = 'Match_event';
require __DIR__ . '/../../src/header.php';
?>
<h1>Match_event (<?= $total ?>)</h1>
<form method="get"><input type="text" name="q" value="<?= h($q) ?>" placeholder="Пошук..."> <button class="btn" type="submit">Знайти</button> <a class="btn" href="create.php">+ Додати</a></form>
<table><thead><tr>
      <th>event_id</th>
      <th>match_id</th>
      <th>player_id</th>
      <th>event_type</th>
      <th>minute</th>
      <th>Дії</th>
    </tr></thead><tbody>
<?php foreach ($rows as $row): ?>
    <tr>
      <td><?= h((string)($row['event_id'] ?? $row['event_id'] ?? '')) ?></td>
      <td><?= h((string)($row['fk_match_id'] ?? $row['match_id'] ?? '')) ?></td>
      <td><?= h((string)($row['fk_player_id'] ?? $row['player_id'] ?? '')) ?></td>
      <td><?= h((string)($row['event_type'] ?? $row['event_type'] ?? '')) ?></td>
      <td><?= h((string)($row['minute'] ?? $row['minute'] ?? '')) ?></td>
      <td><a class="btn light" href="edit.php?id=<?= (int)$row['event_id'] ?>">Редагувати</a> <form class="inline" method="post" action="delete.php" onsubmit="return confirm('Видалити запис?');"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['event_id'] ?>"><button class="btn danger" type="submit">Видалити</button></form></td>
    </tr>
<?php endforeach; ?>
</tbody></table>
<?php if ($pages > 1): ?><div class="pager"><?php for ($p=1; $p<=$pages; $p++): ?><a href="?q=<?= urlencode($q) ?>&page=<?= $p ?>">[<?= $p ?>]</a> <?php endfor; ?></div><?php endif; ?>
</main></body></html>
