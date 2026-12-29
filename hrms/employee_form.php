<?php require 'inc/form.php'; require 'inc/fields.php';
$id = (int)($_GET['id'] ?? 0); $msg = '';
$r = $id ? $db->execute_query('SELECT * FROM employees WHERE employee_id=?', [$id])->fetch_assoc() : [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $cols = array_keys(array_merge(...array_values($sections)));
  $vals = array_map(fn($c)=>trim($_POST[$c] ?? '') === '' ? ($c==='annual_salary' ? 0 : null) : trim($_POST[$c]), $cols);
  try {
    if (($_POST['dob'] ?? '') > date('Y-m-d')) throw new mysqli_sql_exception('future date');
    if ($id) $db->execute_query('UPDATE employees SET '.implode('=?,', $cols).'=? WHERE employee_id=?', [...$vals, $id]);
    else { $db->execute_query('INSERT INTO employees('.implode(',', $cols).') VALUES('.rtrim(str_repeat('?,', count($cols)), ',').')', $vals); $id = $db->insert_id; }
    header("Location: employee.php?id=$id"); exit;
  } catch (mysqli_sql_exception $ex) { $msg = 'Could not save. Check that the Employee ID and NID Number are unique and all values are valid.'; $r = $_POST; }
}
$cur = 'employees'; require 'inc/header.php'; ?>
<form method="post" class="card"><?= csrf() ?><h3><?= $id ? 'Update Employee' : 'Create New Employee' ?></h3><p class="error"><?= e($msg) ?></p>
<?php foreach ($sections as $title=>$list): ?><h4><?= $title ?></h4><div class="grid">
<?php foreach ($list as $c=>$label): $v = $r[$c] ?? ''; ?><label><?= $label ?>
<?php if (isset($options[$c])): ?><select name="<?= $c ?>"><option value="">Select</option>
<?php foreach ($options[$c] as $k=>$t): ?><option value="<?= e($k) ?>" <?= (string)$k===(string)$v?'selected':'' ?>><?= e($t) ?></option><?php endforeach ?></select>
<?php else: $type = in_array($c,['joining_date','dob'])?'date':($c==='email'?'email':($c==='annual_salary'?'number':'text')); ?>
<input type="<?= $type ?>" name="<?= $c ?>" value="<?= e($v) ?>" <?= $c==='dob'?'max="'.date('Y-m-d').'"':'' ?> <?= $type==='number'?'min="0" step="0.01"':'' ?> <?= in_array($c,['emp_code','name'])?'required':'' ?>><?php endif ?></label>
<?php endforeach ?></div><?php endforeach ?><button class="btn"><?= $id ? 'Update' : 'Create Employee' ?></button></form></main></div></body>
