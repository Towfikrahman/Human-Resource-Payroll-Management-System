<?php require_once __DIR__.'/config.php'; require_login(); $u = $_SESSION['user']; ?>
<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>HR Dashboard</title><link rel="stylesheet" href="assets/style.css">
<body><header><b class="avatar"><?= e(strtoupper($u['name'][0])) ?></b> <strong>Welcome, <?= e($u['name']) ?></strong>
<span class="right">Email: <?= e($u['email']) ?></span>
<a class="logout" href="logout.php" onclick="return confirm('Are you sure you want to logout?')">Logout</a></header>
<div class="wrap"><nav><?php if (is_file('assets/logo.png')): ?><img class="logo" src="assets/logo.png" alt=""><?php endif ?><h2>HR Dashboard</h2><small>Manage Employees &amp; Data</small>
<?php $cur ??= $_GET['p'] ?? basename($_SERVER['PHP_SELF'],'.php'); if ($cur==='index') $cur='home';
foreach (['home'=>'Home','employees'=>'Employees','attendance'=>'Attendance','payroll'=>'Payroll',
 'holidays'=>'Holidays','sites'=>'Sites','departments'=>'Departments','notes'=>'Notes'] as $k=>$t): ?>
<a class="<?= $cur===$k?'on':'' ?>" href="<?= $k==='home'?'index.php':'page.php?p='.$k ?>"><i><?= ['home'=>'🏠','employees'=>'👥','attendance'=>'🕒','payroll'=>'💵','holidays'=>'🌴','sites'=>'📍','departments'=>'🏢','notes'=>'📝'][$k] ?></i><?= $t ?></a>
<?php endforeach ?></nav><main>
