<?php
require __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';
$pdo = db();
$q = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$whereSql = '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM `Match` t $whereSql");
$sql = "SELECT t.*, r1.`year` AS `fk_season_id`, r2.`name` AS `fk_home_team_id`, r3.`name` AS `fk_away_team_id`, r4.`name` AS `fk_stadium_id` FROM `Match` t LEFT JOIN `Season` r1 ON t.`season_id` = r1.`season_id`
  LEFT JOIN `Team` r2 ON t.`home_team_id` = r2.`team_id`
  LEFT JOIN `Team` r3 ON t.`away_team_id` = r3.`team_id`
  LEFT JOIN `Stadium` r4 ON t.`stadium_id` = r4.`stadium_id` $whereSql ORDER BY t.`match_id` DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);

$countStmt->execute();
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$title = 'Match';
require __DIR__ . '/../../src/header.php';
?>
<h1>Match (<?= $total ?>)</h1>
<form method="get"><input type="text" name="q" value="<?= h($q) ?>" placeholder="Пошук..."> <button class="btn" type="submit">Знайти</button> <a class="btn" href="create.php">+ Додати</a></form>
<table><thead><tr>
      <th>match_id</th>
      <th>season_id</th>
      <th>home_team_id</th>
      <th>away_team_id</th>
      <th>stadium_id</th>
      <th>match_date</th>
      <th>home_score</th>
      <th>away_score</th>
      <th>Дії</th>
    </tr></thead><tbody>
<?php foreach ($rows as $row): ?>
    <tr>
      <td><?= h((string)($row['match_id'] ?? $row['match_id'] ?? '')) ?></td>
      <td><?= h((string)($row['fk_season_id'] ?? $row['season_id'] ?? '')) ?></td>
      <td><?= h((string)($row['fk_home_team_id'] ?? $row['home_team_id'] ?? '')) ?></td>
      <td><?= h((string)($row['fk_away_team_id'] ?? $row['away_team_id'] ?? '')) ?></td>
      <td><?= h((string)($row['fk_stadium_id'] ?? $row['stadium_id'] ?? '')) ?></td>
      <td><?= h((string)($row['match_date'] ?? $row['match_date'] ?? '')) ?></td>
      <td><?= h((string)($row['home_score'] ?? $row['home_score'] ?? '')) ?></td>
      <td><?= h((string)($row['away_score'] ?? $row['away_score'] ?? '')) ?></td>
      <td><a class="btn light" href="edit.php?id=<?= (int)$row['match_id'] ?>">Редагувати</a> <form class="inline" method="post" action="delete.php" onsubmit="return confirm('Видалити запис?');"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['match_id'] ?>"><button class="btn danger" type="submit">Видалити</button></form> <form class="inline" method="post" action="delete_cascade.php" onsubmit="return confirm('Видалити матч разом із усіма подіями в транзакції?');"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['match_id'] ?>"><button class="btn danger" type="submit">Видалити з подіями (ТР)</button></form></td>
    </tr>
<?php endforeach; ?>
</tbody></table>
<?php if ($pages > 1): ?><div class="pager"><?php for ($p=1; $p<=$pages; $p++): ?><a href="?q=<?= urlencode($q) ?>&page=<?= $p ?>">[<?= $p ?>]</a> <?php endfor; ?></div><?php endif; ?>
</main></body></html>
