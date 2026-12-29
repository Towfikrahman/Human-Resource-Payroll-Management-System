<?php require 'inc/header.php';
$next = "DATE_ADD(dob, INTERVAL (YEAR(CURDATE())-YEAR(dob) + (DATE_FORMAT(dob,'%m%d') < DATE_FORMAT(CURDATE(),'%m%d'))) YEAR)";
$upcoming = $db->query("SELECT name, $next AS d FROM employees WHERE dob IS NOT NULL HAVING DATEDIFF(d,CURDATE()) BETWEEN 1 AND 30 ORDER BY d");
$recent = $db->query("SELECT name, DATE_SUB($next, INTERVAL 1 YEAR) AS d FROM employees WHERE dob IS NOT NULL HAVING DATEDIFF(CURDATE(),d) BETWEEN 1 AND 7 ORDER BY d DESC");
function people($rows) { if (!$rows->num_rows) echo '<p><i>No birthdays</i></p>';
  foreach ($rows as $r) echo '<div class="bday"><b>'.e($r['name']).'</b><br>'.date('M j', strtotime($r['d'])).'</div>'; }
$groups = [ // title, icon, colour, tiles: title, text, page, colour, badge
 ['Employees Management','&#128101;','blue',[['Add New Employee','Creating new employee record','employees','violet','+'],
   ['Total Sites','Project locations','sites','green',''],['Departments','Active teams','departments','red',''],
   ['All Employees','Total active employees','employees','blue',''],['Site Employees','Staff working onsite','employees','yellow','']]],
 ['Salary Management','$','indigo',[['Payroll History Records','Viewing history, preview payslip model','payroll','green','+'],
   ['Payroll Overview','Smart editable salary computation','payroll','indigo','$'],['Bulk download Payslips','Monthly salary slips will be there in History','payroll','violet',''],
   ['Salary Structure','Define pay components','employees','green','$'],['Advances &amp; Deductions','Add advance from Notes','notes','red','&#128176;']]],
 ['Attendance Management','&#128339;','yellow',[['View Attendance','All records overview','attendance','yellow','&#128202;'],['Holidays Management','Adding updating holidays','holidays','blue','H']]],
 ['Other features','&#128421;','green',[['Salary Calculator','Before assigning rough calculation','employees','yellow','&#177;']]],
];
?>
<div class="stats"><?php foreach (['Employees'=>'employees','Departments'=>'departments','Sites'=>'sites','Payslips'=>'payrolls'] as $label=>$t): ?>
<div class="stat"><small>Total <?= $label ?></small><b><?= $db->query("SELECT COUNT(*) FROM $t")->fetch_row()[0] ?></b></div><?php endforeach ?></div>
<section class="card birthdays"><div><h3>&#127881; Upcoming Birthdays</h3><?php people($upcoming) ?></div>
<div class="cake"><span>&#127874;</span><h3>Birthdays</h3></div>
<div><h3>&#127874; Recent Birthdays</h3><?php people($recent) ?></div></section>
<div class="two"><?php foreach ($groups as [$title,$icon,$colour,$items]): ?><section class="card group"><div class="tiles">
<h3><span class="icon <?= $colour ?>"><?= $icon ?></span><?= $title ?></h3>
<?php if (count($items)<5) echo '<i></i>';
foreach ($items as $k=>[$t,$d,$p,$c,$b]): if ($t==='') continue; ?>
<a class="tile <?= $c ?>" href="page.php?p=<?= $p ?>"><span><b><?= $t ?></b><small><?= $d ?></small></span><?php if ($b): ?><em><?= $b ?></em><?php endif ?></a>
<?php endforeach ?></div></section><?php endforeach ?></div>
</main></div></body>
