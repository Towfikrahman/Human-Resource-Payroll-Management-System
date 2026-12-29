<?php require 'inc/form.php';
$id = (int)($_GET['id'] ?? 0);
$rows = $db->execute_query('SELECT * FROM payroll_history WHERE pay_month=? AND (?=0 OR employee_id=?)', [($_GET['m'] ?? '').'-01', $id, $id]); ?>
<!doctype html><meta charset="utf-8"><title>Payslip</title><link rel="stylesheet" href="assets/style.css">
<body class="slips"><button class="btn noprint" onclick="window.print()">Print / Save as PDF</button>
<?php foreach ($rows as $r):
    $bonus = $r['monthly_salary'] * $r['basic_percent'] / 100 * $r['bonus_percent'] / 100; ?>
<section class="card slip"><h2>HR Dashboard — Payslip, <?= date('F Y', strtotime($r['pay_month'])) ?></h2>
<p><b><?= e($r['name']) ?></b> (<?= e($r['emp_code']) ?>) · <?= e($r['designation']) ?> · <?= e($r['site_name']) ?></p>
<table><?php foreach (['Monthly Salary' => money($r['monthly_salary']), 'Bonus' => money($bonus),
    'Paid Days' => ($r['present_days'] + $r['weekly_off_days'] + $r['holiday_days']).' / '.$r['total_days'],
    'Earnings' => money($r['earnings']), 'Tax' => money($r['tax']), 'Other Deduction' => money($r['other_deduction']),
    'Advance' => money($r['advance_amount']), 'Net Pay' => money($r['net_pay'])] as $label => $value) echo "<tr><td>$label<td>$value"; ?></table>
<div class="sign"><span>Employee Signature</span><span>HR Signature</span></div></section>
<?php endforeach ?></body>
