<?php require 'inc/form.php';
$month = preg_match('/^\d{4}-\d{2}$/', $_GET['m'] ?? '') ? $_GET['m'] : date('Y-m');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->execute_query('REPLACE INTO attendance(employee_id,att_date,status) VALUES(?,?,?)', [$_POST['emp'], $_POST['date'], $_POST['status']]);
    exit;
}
$holidays = array_column($db->query('SELECT holiday_date FROM holidays')->fetch_all(), 0);
$marks = [];
foreach ($db->execute_query('SELECT * FROM attendance WHERE att_date LIKE ?', ["$month%"]) as $a) $marks[$a['employee_id']][$a['att_date']] = $a['status'];
$days = date('t', strtotime("$month-01"));
require 'inc/header.php'; ?>
<div class="row"><h2>Attendance</h2><input type="month" value="<?= $month ?>" onchange="window.location='?m='+this.value"></div>
<div class="scroll"><table class="sheet"><tr><th>Employee
<?php for ($d = 1; $d <= $days; $d++): ?><th><?= date('D', strtotime("$month-$d")) ?><br><?= $d ?><?php endfor ?><th>P<th>½<th>TP</tr>
<?php foreach ($db->query('SELECT employee_id,name,joining_date FROM employees ORDER BY employee_id') as $emp): $full = $half = 0; ?>
<tr><td><b><?= e($emp['name']) ?></b>
<?php for ($d = 1; $d <= $days; $d++):
    $date = sprintf('%s-%02d', $month, $d); $status = $marks[$emp['employee_id']][$date] ?? '';
    if ($emp['joining_date'] && $date < $emp['joining_date']) { echo '<td>—'; continue; }
    if (in_array(date('N', strtotime($date)), [5, 6])) { echo '<td class="off">Off'; continue; }
    if (in_array($date, $holidays)) { echo '<td class="hol">PH'; continue; }
    if ($status === 'P') $full++; elseif ($status === 'AM' || $status === 'PM') $half++; ?>
<td class="s<?= $status ?>"><select onchange="mark(<?= $emp['employee_id'] ?>,'<?= $date ?>',this)">
<?php foreach (['' => '--', 'P' => '✓', 'AM' => '½ AM', 'PM' => '½ PM', 'A' => '✗'] as $v => $t): if ($v === '' && $status) continue; ?><option value="<?= $v ?>" <?= $v === $status ? 'selected' : '' ?>><?= $t ?></option><?php endforeach ?></select>
<?php endfor ?><td class="p"><?= $full ?><td class="h"><?= $half ?><td class="tp"><b><?= $full + $half / 2 ?></b></tr>
<?php endforeach ?></table></div>
<form id="f"><?= csrf() ?></form>
<script>
async function mark(emp, date, select) {
    const data = new FormData(f);
    data.set('emp', emp); data.set('date', date); data.set('status', select.value);
    const reply = await fetch(location.href, { method: 'POST', body: data });
    if (!reply.ok || reply.redirected) return alert('Not saved. Please refresh the page.');
    select.parentElement.className = 's' + select.value;
    const row = select.closest('tr');
    const full = row.querySelectorAll('td.sP').length;
    const half = row.querySelectorAll('td.sAM, td.sPM').length;
    row.querySelector('.p').textContent = full;
    row.querySelector('.h').textContent = half;
    row.querySelector('.tp b').textContent = full + half / 2;
}
</script>
</main></div></body>
