<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$id = $_GET['id'] ?? $_POST['id'] ?? '';
if (!valid_id($id)) exit('Record not found. <a href="index.php">Back</a>');
$s=$pdo->prepare("SELECT * FROM employees WHERE id=:id"); $s->execute(['id'=>$id]); $existing=$s->fetch();
if (!$existing) exit('Record not found. <a href="index.php">Back</a>');
$data=[]; foreach (["employee_number", "full_name", "email", "department", "shift_number"] as $field) $data[$field]=$existing[$field];
$errors=[];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!valid_id($_POST['id'] ?? '') || (int)$_POST['id'] !== (int)$id) $errors[] = 'Invalid record ID.';
    $data['employee_number'] = trim((string)($_POST['employee_number'] ?? ''));
    if ($data['employee_number'] === '') $errors[] = 'Employee Number is required.';
    if (mb_strlen($data['employee_number']) > 30) $errors[] = 'Employee Number must not exceed 30 characters.';
    $data['full_name'] = trim((string)($_POST['full_name'] ?? ''));
    if ($data['full_name'] === '') $errors[] = 'Full Name is required.';
    if (mb_strlen($data['full_name']) > 100) $errors[] = 'Full Name must not exceed 100 characters.';
    $data['email'] = trim((string)($_POST['email'] ?? ''));
    if ($data['email'] === '') $errors[] = 'Email Address is required.';
    if (mb_strlen($data['email']) > 100) $errors[] = 'Email Address must not exceed 100 characters.';
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    $data['department'] = trim((string)($_POST['department'] ?? ''));
    if ($data['department'] === '') $errors[] = 'Department is required.';
    if (mb_strlen($data['department']) > 100) $errors[] = 'Department must not exceed 100 characters.';
    $data['shift_number'] = trim((string)($_POST['shift_number'] ?? ''));
    if ($data['shift_number'] === '') $errors[] = 'Shift Number is required.';
    if ($data['shift_number'] !== '' && !in_array($data['shift_number'], ['1','2','3','4'], true)) $errors[] = 'Shift number must be 1, 2, 3, or 4.';
    if (!$errors) {
        $s=$pdo->prepare("UPDATE employees SET employee_number = :employee_number, full_name = :full_name, email = :email, department = :department, shift_number = :shift_number WHERE id=:id");
        $data['id']=$id; $s->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Edit Record</title></head><body>
<h1>Edit Record</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post"><input type="hidden" name="id" value="<?= h($id) ?>"><p><label>Employee Number: <input type="text" name="employee_number" value="<?= h($data['employee_number'] ?? '') ?>" maxlength="30" required></label></p>
<p><label>Full Name: <input type="text" name="full_name" value="<?= h($data['full_name'] ?? '') ?>" maxlength="100" required></label></p>
<p><label>Email Address: <input type="email" name="email" value="<?= h($data['email'] ?? '') ?>" maxlength="100" required></label></p>
<p><label>Department: <input type="text" name="department" value="<?= h($data['department'] ?? '') ?>" maxlength="100" required></label></p>
<p><label>Shift Number: <select name="shift_number" required><option value="">Select shift</option><option value='1' <?= (($data['shift_number'] ?? '') === '1') ? 'selected' : '' ?>>1</option>
<option value='2' <?= (($data['shift_number'] ?? '') === '2') ? 'selected' : '' ?>>2</option>
<option value='3' <?= (($data['shift_number'] ?? '') === '3') ? 'selected' : '' ?>>3</option>
<option value='4' <?= (($data['shift_number'] ?? '') === '4') ? 'selected' : '' ?>>4</option></select></label></p><button type="submit">Save</button></form>
<p><a href="index.php">Cancel / Back to List</a></p></body></html>
