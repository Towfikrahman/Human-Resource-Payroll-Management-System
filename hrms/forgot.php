<?php require 'inc/config.php'; require 'inc/mail.php'; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = $_POST['email']; $otp = (string)random_int(100000, 999999);
    $user = $db->execute_query('SELECT user_id FROM users WHERE email=?', [$email])->fetch_assoc();
    if ($user && send_mail($email, 'Your OTP', "Your OTP is $otp. It expires in 10 minutes.")) {
        $db->execute_query('UPDATE users SET otp_hash=?, otp_expires_at=NOW()+INTERVAL 10 MINUTE WHERE user_id=?', [password_hash($otp, PASSWORD_DEFAULT), $user['user_id']]);
        $_SESSION['reset'] = $user['user_id']; $_SESSION['tries'] = 0;
        $msg = 'OTP sent. Check your email.';
    } else $msg = 'Could not send OTP. Check the email address and mail settings.';
} elseif (isset($_POST['otp'], $_SESSION['reset'])) {
    $user = $db->execute_query('SELECT otp_hash FROM users WHERE user_id=? AND otp_expires_at>NOW()', [$_SESSION['reset']])->fetch_assoc();
    if ($_SESSION['tries']++ < 5 && $user && password_verify($_POST['otp'], (string)$user['otp_hash']) && strlen($_POST['password']) >= 6) {
        $db->execute_query('UPDATE users SET password_hash=?, otp_hash=NULL WHERE user_id=?', [password_hash($_POST['password'], PASSWORD_DEFAULT), $_SESSION['reset']]);
        unset($_SESSION['reset']); header('Location: login.php'); exit;
    }
    $msg = 'Wrong or expired OTP, or password shorter than 6 characters.';
} ?>
<!doctype html><meta charset="utf-8"><title>Reset Password</title><link rel="stylesheet" href="assets/style.css">
<body class="login"><form method="post" class="card small"><h2>Verify &amp; Reset Password</h2><p><?= e($msg) ?></p>
<?php if (isset($_SESSION['reset'])): ?><input name="otp" placeholder="Enter OTP" required><input type="password" name="password" placeholder="New Password" required><button class="main">Reset Password</button>
<?php else: ?><input type="email" name="email" placeholder="Enter your email" required><button class="main">Send OTP</button><?php endif ?>
<a href="login.php">Back to login</a></form></body>
