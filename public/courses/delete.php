<?php
declare(strict_types=1);
require __DIR__ . '/../../src/db.php';
require __DIR__ . '/../../src/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
csrf_check();

try {
    $st = db()->prepare('DELETE FROM courses WHERE id = ?');
    $st->execute([(int)($_POST['id'] ?? 0)]);
    flash('ok', 'Дисципліну видалено.');
} catch (PDOException $e) {
    if ($e->errorInfo[1] === 1451) {   // FK: на запис посилаються інші таблиці
        flash('err', 'Не можна видалити: на дисципліну є записи студентів (enrollments).');
    } else {
        throw $e;
    }
}
redirect('index.php');
