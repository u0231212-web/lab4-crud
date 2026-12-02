<?php
/** @var array $data     значення полів
 *  @var array $errors   помилки
 *  @var array $stadiums довідник стадіонів
 *  @var bool  $isEdit   чи це режим редагування */
$isEdit = $isEdit ?? false;
?>
<form method="post" novalidate>
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

  <label for="team_id">ID команди</label>
  <input id="team_id" name="team_id" type="number" min="1"
         value="<?= h((string)($data['team_id'] ?? '')) ?>"
         <?= $isEdit ? 'readonly' : 'required' ?>>
  <?php if (isset($errors['team_id'])): ?><div class="err-text"><?= h($errors['team_id']) ?></div><?php endif; ?>

  <label for="name">Назва команди</label>
  <input id="name" name="name" value="<?= h((string)($data['name'] ?? '')) ?>" required>
  <?php if (isset($errors['name'])): ?><div class="err-text"><?= h($errors['name']) ?></div><?php endif; ?>

  <label for="city">Місто</label>
  <input id="city" name="city" value="<?= h((string)($data['city'] ?? '')) ?>" required>
  <?php if (isset($errors['city'])): ?><div class="err-text"><?= h($errors['city']) ?></div><?php endif; ?>

  <label for="stadium_id">Стадіон</label>
  <select id="stadium_id" name="stadium_id">
    <option value="">— оберіть —</option>
    <?php foreach ($stadiums as $st): ?>
      <option value="<?= (int)$st['stadium_id'] ?>"
        <?= (string)$st['stadium_id'] === (string)($data['stadium_id'] ?? '') ? 'selected' : '' ?>>
        <?= h((string)$st['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($errors['stadium_id'])): ?><div class="err-text"><?= h($errors['stadium_id']) ?></div><?php endif; ?>

  <p style="margin-top:18px">
    <button class="btn" type="submit">Зберегти</button>
    <a class="btn light" href="index.php">Скасувати</a>
  </p>
</form>