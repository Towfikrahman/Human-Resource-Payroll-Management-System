<?php require_once __DIR__.'/config.php'; require_login();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) die('Session expired. Please refresh the page.');
function csrf() { return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">'; }
function money($n) { return '$'.number_format((float)$n, 2); }
