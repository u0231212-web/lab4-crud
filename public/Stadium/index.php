<?php
require __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';
$pdo = db();
$q = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$whereSql = '';
if ($q !== '') { $whereSql = 'WHERE (t.`name` LIKE :q)'; }
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM `Stadium` t $whereSql");
$sql = "SELECT t.* FROM `Stadium` t  $whereSql ORDER BY t.`stadium_id` DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
if ($q !== '') { $countStmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR); $stmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR); }
$countStmt->execute();
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$title = 'Stadium';
require __DIR__ . '/../../src/header.php';
?>
<h1>Stadium (<?= $total ?>)</h1>
<form method="get"><input type="text" name="q" value="<?= h($q) ?>" placeholder="Пошук..."> <button class="btn" type="submit">Знайти</button> <a class="btn" href="create.php">+ Додати</a></form>
<table><thead><tr>
      <th>stadium_id</th>
      <th>name</th>
      <th>capacity</th>
      <th>Дії</th>
    </tr></thead><tbody>
<?php foreach ($rows as $row): ?>
    <tr>
      <td><?= h((string)($row['stadium_id'] ?? $row['stadium_id'] ?? '')) ?></td>
      <td><?= h((string)($row['name'] ?? $row['name'] ?? '')) ?></td>
      <td><?= h((string)($row['capacity'] ?? $row['capacity'] ?? '')) ?></td>
      <td><a class="btn light" href="edit.php?id=<?= (int)$row['stadium_id'] ?>">Редагувати</a> <form class="inline" method="post" action="delete.php" onsubmit="return confirm('Видалити запис?');"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$row['stadium_id'] ?>"><button class="btn danger" type="submit">Видалити</button></form></td>
    </tr>
<?php endforeach; ?>
</tbody></table>
<?php if ($pages > 1): ?><div class="pager"><?php for ($p=1; $p<=$pages; $p++): ?><a href="?q=<?= urlencode($q) ?>&page=<?= $p ?>">[<?= $p ?>]</a> <?php endfor; ?></div><?php endif; ?>
</main></body></html>
