<?php require 'inc/form.php'; require 'inc/fields.php';
$id = (int)($_GET['id'] ?? 0); $tab = $_GET['tab'] ?? 'details'; $msg = '';
$load = fn() => $db->execute_query('SELECT e.*, d.department_name FROM employees e LEFT JOIN departments d USING(department_id) WHERE employee_id=?', [$id])->fetch_assoc();
$r = $load(); if (!$r) { header('Location: employees.php'); exit; }
$in = ['annual'=>$r['annual_salary'],'basic'=>$r['basic_percent'],'bonus'=>$r['bonus_percent'],'other'=>$r['other_deduction'],'tax'=>$r['tax_percent']];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['delete'])) {
    $db->execute_query('DELETE FROM employees WHERE employee_id=?', [$id]);
    if ($r['photo_path'] && is_file($r['photo_path'])) unlink($r['photo_path']);
    header('Location: employees.php'); exit;
  }
  if ($tab==='photo') {
    $tmp = $_FILES['photo']['tmp_name'] ?? ''; $info = $tmp ? getimagesize($tmp) : false;
    $ext = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png'][$info[2] ?? 0] ?? null;
    if ($ext && move_uploaded_file($tmp, $path = "uploads/emp$id.$ext")) { $db->execute_query('UPDATE employees SET photo_path=? WHERE employee_id=?', [$path, $id]); $r = $load(); }
    else $msg = 'Please upload a small JPG or PNG image.';
  }
  if ($tab==='salary') {
    foreach (['annual','basic','bonus','other'] as $k) $in[$k] = max(0, (float)$_POST[$k]);
    $in['tax'] = isset($_POST['use_tax']) ? max(0, (float)$_POST['tax']) : 0;
    if (isset($_POST['save'])) { $db->execute_query('UPDATE employees SET annual_salary=?,basic_percent=?,bonus_percent=?,other_deduction=?,tax_percent=? WHERE employee_id=?', [...array_values($in), $id]); $msg = 'Salary saved'; }
  }
}
$cur = 'employees'; require 'inc/header.php'; ?>
<section class="card row profile"><?php if ($r['photo_path']): ?><img src="<?= e($r['photo_path']) ?>?<?= time() ?>" alt=""><?php else: ?><span class="big"><?= e(mb_substr($r['name'],0,1)) ?></span><?php endif ?>
<div><h2><?= e($r['name']) ?></h2><p><?= e($r['designation']) ?></p><p>Employee ID: <?= e($r['emp_code']) ?> | Phone: <?= e($r['mobile']) ?> | Department: <?= e($r['department_name'] ?? 'N/A') ?></p></div></section>
<p class="pager"><?php foreach (['details'=>'Details','salary'=>'Salary Structure','photo'=>'Profile Picture','delete'=>'Delete Section'] as $k=>$t): ?>
<a class="<?= $tab===$k?'btn':'' ?>" href="?id=<?= $id ?>&tab=<?= $k ?>"><?= $t ?></a> <?php endforeach ?></p><p class="error"><?= e($msg) ?></p>
<?php if ($tab==='salary'):
 $m=$in['annual']/12; $basic=$m*$in['basic']/100; $bonus=$basic*$in['bonus']/100; $gross=$m+$bonus; $tax=$gross*$in['tax']/100; $net=$gross-$tax-$in['other']; ?>
<form method="post" class="card"><?= csrf() ?><h3>Salary Calculator</h3><div class="grid">
<?php foreach (['annual'=>'Annual Salary ($)','basic'=>'Basic %','bonus'=>'Bonus (% of Basic)','other'=>'Other Deduction ($ monthly)'] as $k=>$t): ?>
<label><?= $t ?><input type="number" step="0.01" min="0" name="<?= $k ?>" value="<?= e($in[$k]) ?>"></label><?php endforeach ?>
<label><span><input type="checkbox" name="use_tax" <?= $in['tax']>0?'checked':'' ?>> Include Tax (%)</span><input type="number" step="0.01" min="0" max="100" name="tax" value="<?= $in['tax']>0?e($in['tax']):5 ?>"></label></div>
<button class="btn">Calculate</button> <button class="btn" name="save">Save</button>
<h4>Monthly Breakdown</h4><table><?php foreach (['Basic'=>$basic,'Bonus'=>$bonus,'Gross'=>$gross,'Tax'=>$tax,'Other Deduction'=>$in['other'],'Net In-Hand (Gross - Tax - Other)'=>$net] as $t=>$v): ?><tr><td><?= $t ?><td><?= money($v) ?></tr><?php endforeach ?></table>
<h4>Annual</h4><p>Annual Salary: <?= money($in['annual']) ?><br><b>Annual In-Hand: <?= money($net*12) ?></b></p></form>
<?php elseif ($tab==='photo'): ?><form method="post" enctype="multipart/form-data" class="card row"><?= csrf() ?><input type="file" name="photo" accept="image/jpeg,image/png" required><button class="btn">Upload Photo</button></form>
<?php elseif ($tab==='delete'): ?><form method="post" class="card" onsubmit="return confirm('Delete this employee?')"><?= csrf() ?><h3 class="error">Warning: Deleting This Employee</h3>
<p>Salary, payroll history, attendance, notes and photo will be permanently deleted.</p><button class="logout" name="delete">Delete Employee</button></form>
<?php else: ?><a class="btn" href="employee_form.php?id=<?= $id ?>">Update Details</a>
<?php foreach ($sections as $title=>$list): ?><section class="card"><h4><?= $title ?></h4><div class="grid">
<?php foreach ($list as $c=>$label): ?><p class="line"><?= $label ?><b><?= e(isset($options[$c]) ? ($options[$c][$r[$c]] ?? '') : $r[$c]) ?></b></p><?php endforeach ?></div></section><?php endforeach; endif ?>
</main></div></body>
