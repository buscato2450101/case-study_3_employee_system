<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$id = $_GET['id'] ?? '';
$record = false;
if (valid_id($id)) { $s=$pdo->prepare("SELECT * FROM employees WHERE id=:id"); $s->execute(['id'=>$id]); $record=$s->fetch(); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>View Record</title></head><body>
<h1>Record Details</h1><?php if (!$record): ?><p>Record not found.</p><?php else: ?>
<p><strong>ID:</strong> <?= h($record['id']) ?></p><p><strong>Employee Number:</strong> <?= h($record['employee_number']) ?></p><p><strong>Full Name:</strong> <?= h($record['full_name']) ?></p><p><strong>Email Address:</strong> <?= h($record['email']) ?></p><p><strong>Department:</strong> <?= h($record['department']) ?></p><p><strong>Shift Number:</strong> <?= h($record['shift_number']) ?></p><?php endif; ?>
<p><a href="index.php">Back to List</a></p></body></html>
