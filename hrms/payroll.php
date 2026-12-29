<?php require 'inc/form.php';
$month = preg_match('/^\d{4}-\d{2}$/', $_GET['m'] ?? '') ? $_GET['m'] : date('Y-m');
$history = isset($_GET['history']);
$first = "$month-01";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->begin_transaction();   // all selected payrolls are saved, or none
    foreach (array_diff($_POST['emp'] ?? [], $paid) as $id) $db->execute_query('CALL generate_payroll(?,?)', [$id, $first]);
    $db->commit();
    header("Location: payroll.php?m=$month"); exit;
}
$paid = array_column($db->execute_query('SELECT employee_id FROM payrolls WHERE pay_month=?', [$first])->fetch_all(), 0);
$load = fn() => $db->execute_query('SELECT * FROM payroll_history WHERE pay_month=? ORDER BY employee_id', [$first])->fetch_all(MYSQLI_ASSOC);
if ($history) $rows = $load();
else {   // preview: calculate inside a transaction, then undo it
    $db->begin_transaction();
    $joined = $db->execute_query('SELECT employee_id FROM employees WHERE joining_date IS NULL OR joining_date<=LAST_DAY(?)', [$first]);
    foreach (array_diff(array_column($joined->fetch_all(), 0), $paid) as $id) $db->execute_query('CALL generate_payroll(?,?)', [$id, $first]);
    $rows = $load();
    $db->rollback();
}
$head = ['S.No','Emp ID','Name','Fixed Salary','Total Days','Working Days','Present','Absent','Holidays','Earnings','Net Pay','Attendance %'];
$table = [];
foreach ($rows as $i => $r) $table[$r['employee_id']] = [$i+1, $r['emp_code'], $r['name'], money($r['monthly_salary']), $r['total_days'], $r['working_days'],
    (float)$r['present_days'], $r['working_days'] - $r['present_days'], $r['holiday_days'], money($r['earnings']), money($r['net_pay']),
    round($r['present_days'] / max(1, $r['working_days']) * 100).'%'];
if (isset($_GET['export'])) {   // CSV file opens in Excel
    $head[] = 'Status';
    foreach ($table as $id => &$line) $line[] = in_array($id, $paid) ? 'Paid' : 'Unpaid';
    unset($line);
    header('Content-Type: text/csv'); header("Content-Disposition: attachment; filename=payroll-$month.csv");
    $out = fopen('php://output', 'w');
    foreach ([$head, ...$table] as $line) fputcsv($out, $line, ',', '"', '');
    exit;
}
$cur = 'payroll'; require 'inc/header.php'; $q = "m=$month".($history ? '&history=1' : ''); ?>
<div class="row"><h2><?= $history ? 'Submitted Payroll History' : 'Payroll' ?></h2>
<input type="month" value="<?= $month ?>" onchange="window.location='?<?= $history ? 'history=1&' : '' ?>m='+this.value">
<a class="btn" href="?<?= $history ? "m=$month" : "m=$month&history=1" ?>"><?= $history ? 'Back to Payroll' : 'Payroll History' ?></a>
<a class="btn green-btn" href="?<?= $q ?>&export=1">Export Excel</a>
<a class="btn" href="report.php">Payment Report</a>
<?php if ($history && $rows): ?><a class="btn" href="payslip.php?m=<?= $month ?>">All Payslips</a><?php endif ?></div>
<form method="post" action="?m=<?= $month ?>"><?= csrf() ?><div class="scroll"><table><tr><?php foreach ($head as $h) echo "<th>$h"; ?><th><?= $history ? 'Payslip' : 'Select' ?></tr>
<?php foreach ($table as $id => $line): ?><tr><?php foreach ($line as $cell) echo '<td>'.e($cell); ?>
<td><?php if ($history): ?><a href="payslip.php?m=<?= $month ?>&id=<?= $id ?>">View</a><?php elseif (in_array($id, $paid)): ?><span class="paid">Paid ✓</span><?php else: ?><input type="checkbox" name="emp[]" value="<?= $id ?>"><?php endif ?></tr>
<?php endforeach ?></table></div>
<?php if (!$history): ?><button class="btn">Final Submit Selected</button><?php endif ?></form></main></div></body>
