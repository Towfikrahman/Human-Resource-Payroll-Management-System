<?php require 'inc/config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $db->prepare('SELECT user_id,name,email,password_hash FROM users WHERE email=?');
    $q->bind_param('s', $_POST['email']); $q->execute();
    $u = $q->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['password_hash'])) {
        session_regenerate_id(true); unset($u['password_hash']); $_SESSION['user'] = $u;
        header('Location: index.php'); exit;
    }
    $error = 'Invalid credentials';
}
?>
<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>HR Dashboard - Login</title><link rel="stylesheet" href="assets/style.css">
<body class="login"><div class="box">
<form method="post">
 <h1>Welcome Back!</h1><p>Login to your HR Management Dashboard</p>
 <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif ?>
 <label>Email<input type="email" name="email" placeholder="Enter email" required></label>
 <label>Password<span class="pw"><input type="password" name="password" id="pw" placeholder="Enter Password" required>
 <button type="button" onclick="pw.type=pw.type==='password'?'text':'password'" aria-label="Show password">&#128065;</button></span></label>
 <button class="main">Login</button>
 <a href="forgot.php">Forgot Password?</a>
</form>
<div class="art"><?php if (is_file('assets/login.png')): ?><img src="assets/login.png" alt=""><?php else: ?><span>HR Dashboard</span><?php endif ?></div>
</div></body>
