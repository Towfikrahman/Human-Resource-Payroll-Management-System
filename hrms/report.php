<?php require 'inc/form.php';
$year = (int)($_GET['y'] ?? date('Y'));
$rows = $db->execute_query('SELECT MONTH(pay_month) m, COUNT(*) staff, SUM(earnings) earnings, SUM(tax) tax,
    SUM(other_deduction) other, SUM(advance_amount) advance, SUM(net_pay) net
    FROM payroll_history WHERE YEAR(pay_month)=? GROUP BY MONTH(pay_month) ORDER BY m', [$year])->fetch_all(MYSQLI_ASSOC);
$head = ['Month', 'Employees Paid', 'Earnings', 'Tax', 'Other Deduction', 'Advance', 'Net Payment'];
$keys = ['earnings', 'tax', 'other', 'advance', 'net'];
$table = [];
foreach ($rows as $r) $table[] = [date('F', mktime(0, 0, 0, $r['m'], 1)), $r['staff'], ...array_map(fn($k) => money($r[$k]), $keys)];
$total = ["Annual Total $year", '', ...array_map(fn($k) => money(array_sum(array_column($rows, $k))), $keys)];
if (isset($_GET['export'])) {
    header('Content-Type: text/csv'); header("Content-Disposition: attachment; filename=payment-report-$year.csv");
    $out = fopen('php://output', 'w');
    foreach ([$head, ...$table, $total] as $line) fputcsv($out, $line, ',', '"', '');
    exit;
}
$cur = 'payroll'; require 'inc/header.php'; ?>
<div class="row noprint"><h2>Company Payment Report</h2>
<input type="number" value="<?= $year ?>" min="2000" max="2100" onchange="window.location='?y='+this.value">
<a class="btn green-btn" href="?y=<?= $year ?>&export=1">Download Excel</a>
<button class="btn" onclick="window.print()">Print / PDF</button></div>
<table><tr><?php foreach ($head as $h) echo "<th>$h"; ?></tr>
<?php foreach ($table as $line) echo '<tr><td>'.implode('<td>', $line); ?>
<tr class="total"><td><?= implode('<td>', $total) ?></tr></table></main></div></body>
