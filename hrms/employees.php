<?php require 'inc/form.php';
if (isset($_GET['export'])) {
    header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename=employees.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Employee ID','Name','Designation','Department','Site','Email','Mobile','Joining Date','Monthly Salary'], ',', '"', '');
    foreach ($db->query('SELECT emp_code, name, designation, department_name, site_name, email, mobile, joining_date, ROUND(annual_salary/12,2)
        FROM employees LEFT JOIN departments USING(department_id) LEFT JOIN sites USING(site_id) ORDER BY employee_id')->fetch_all() as $line)
        fputcsv($out, $line, ',', '"', '');
    exit;
}
require 'inc/header.php';
$s = '%'.($_GET['q'] ?? '').'%'; $page = max(1, (int)($_GET['n'] ?? 1));
$from = 'FROM employees e LEFT JOIN departments d USING(department_id) LEFT JOIN sites s USING(site_id)
 WHERE e.name LIKE ? OR d.department_name LIKE ? OR s.site_name LIKE ?';
$pages = max(1, ceil($db->execute_query("SELECT COUNT(*) c $from", [$s,$s,$s])->fetch_assoc()['c']/10));
$rows = $db->execute_query("SELECT e.*, d.department_name, s.site_name $from ORDER BY e.employee_id LIMIT 10 OFFSET ".(($page-1)*10), [$s,$s,$s]); ?>
<form class="row"><h3>Manage Employee Details</h3><input name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search by Name, Department, or Site">
<a class="btn" href="employee_form.php">Add New Employee</a>
<a class="btn green-btn" href="?export=1">Download List</a>
<b>Total: <?= $db->query('SELECT COUNT(*) FROM employees')->fetch_row()[0] ?></b></form>
<table><tr><th>S.No<th>Employee ID<th>Image<th>Name<th>Email<th>Department<th>Site<th>Designation<th>Actions</tr>
<?php $i=($page-1)*10; foreach ($rows as $r): ?><tr><td><?= ++$i ?><td><?= e($r['emp_code']) ?>
<td><?php if ($r['photo_path']): ?><img class="thumb" src="<?= e($r['photo_path']) ?>" alt=""><?php endif ?>
<td><?= e($r['name']) ?><td><?= e($r['email']) ?><td><?= e($r['department_name']) ?><td><?= e($r['site_name']) ?><td><?= e($r['designation']) ?>
<td><a class="btn" href="employee.php?id=<?= $r['employee_id'] ?>">More</a></tr><?php endforeach ?></table>
<p class="pager"><?php for ($n=1;$n<=$pages;$n++): ?><a class="<?= $n===$page?'btn':'' ?>" href="?n=<?= $n ?>&q=<?= urlencode($_GET['q'] ?? '') ?>"><?= $n ?></a> <?php endfor ?></p>
</main></div></body>
