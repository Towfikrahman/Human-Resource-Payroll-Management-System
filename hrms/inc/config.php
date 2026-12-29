<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try { $db = new mysqli('localhost', 'root', '', 'hrms'); }
catch (mysqli_sql_exception $ex) { die('Database connection failed. Start MySQL and import database.sql.'); }
$db->set_charset('utf8mb4');
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function require_login() { if (empty($_SESSION['user'])) { header('Location: login.php'); exit; } }
