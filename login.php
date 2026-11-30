<?php
require_once __DIR__ . '/admin-config.php';

if (is_admin_logged_in()) {
    header('Location: admin.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $usernameValid = hash_equals(ADMIN_USERNAME, $username);
    $passwordValid = hash_equals(ADMIN_PASSWORD_SHA256, hash('sha256', $password));

    if ($usernameValid && $passwordValid) {
        session_regenerate_id(true);
        $_SESSION['admin_authenticated'] = true;
        $_SESSION['admin_username'] = ADMIN_USERNAME;
        header('Location: admin.php');
        exit;
    }
    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <script>if(/\.(html|php)$/i.test(location.pathname)){history.replaceState(null,'',(location.pathname.replace(/\.(html|php)$/i,'').replace(/\/index$/i,'')||'/')+location.search+location.hash);}</script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - Life Changers Ind</title>
  <link rel="icon" href="assets/logo/image-mark-transparent.png?v=logo-favicon-2" type="image/png">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    html, body { height: 100%; overflow: hidden; } body { min-height: 100vh; display: grid; place-items: center; padding: 24px; background: linear-gradient(135deg, #070a1c, #161e4c); }.admin-login { width: min(100%, 470px); overflow: hidden; border: 1px solid rgba(255,255,255,.13); border-radius: 26px; background: #fff; box-shadow: 0 26px 70px rgba(0,0,0,.3); }.admin-login-form { padding: 36px 44px 42px; }.admin-login-logo { display: grid; place-items: center; width: 66px; height: 66px; margin: 0 auto 20px; border-radius: 18px; background: #f4f6fc; box-shadow: 0 7px 18px rgba(59,76,138,.12); }.admin-login-logo img { width: 52px; height: 52px; object-fit: contain; }.admin-login-form h1 { margin: 0 0 7px; color: #0f1638; font-size: 1.8rem; font-weight: 800; text-align: center; }.admin-login-form > p { margin: 0 0 22px; color: #66708d; text-align: center; }.admin-field { margin-bottom: 14px; }.admin-field label { display: block; margin-bottom: 6px; color: #263252; font-size: .88rem; font-weight: 700; }.admin-input { display: flex; align-items: center; border: 1px solid #dfe4f2; border-radius: 12px; }.admin-input:focus-within { border-color: #3b4c8a; box-shadow: 0 0 0 4px rgba(59,76,138,.1); }.admin-input > i { margin-left: 14px; color: #7480a2; }.admin-input input { width: 100%; padding: 11px 12px; border: 0; outline: 0; color: #0f1638; }.admin-input input::-ms-reveal, .admin-input input::-ms-clear { display: none; }.password-toggle { margin-right: 12px; padding: 4px; border: 0; background: transparent; color: #66708d; cursor: pointer; }.admin-submit { width: 100%; margin-top: 5px; padding: 12px 20px; border: 0; border-radius: 12px; color: #fff; background: var(--gradient-primary); box-shadow: 0 9px 22px rgba(59,76,138,.28); font-weight: 800; cursor: pointer; }.admin-note { min-height: 18px; margin: 12px 0 0; color: #d8485b; font-size: .84rem; text-align: center; }.admin-back { margin-top: 18px; color: #66708d; font-size: .88rem; text-align: center; }.admin-back a { color: #3b4c8a; font-weight: 700; text-decoration: none; } @media (max-width: 767px) { body { padding: 10px; }.admin-login { width: min(100%, 360px); border-radius: 22px; }.admin-login-form { padding: 24px 26px 28px; }.admin-login-logo { width: 54px; height: 54px; margin-bottom: 14px; border-radius: 15px; }.admin-login-logo img { width: 42px; height: 42px; }.admin-login-form h1 { font-size: 1.55rem; }.admin-login-form > p { margin-bottom: 17px; font-size: .9rem; }.admin-field { margin-bottom: 11px; }.admin-input input { padding: 10px 9px; font-size: .88rem; }.admin-submit { padding: 11px 16px; }.admin-back { margin-top: 14px; } }
  </style>
</head>
<body>
  <main class="admin-login"><section class="admin-login-form" aria-labelledby="login-title"><div class="admin-login-logo"><img src="assets/logo/image.png" alt="Life Changers Ind logo"></div><h1 id="login-title">Admin Login</h1><p>Enter your details to access the admin panel.</p><form method="post" action="login.php"><div class="admin-field"><label for="adminUsername">Username</label><div class="admin-input"><i class="fas fa-user"></i><input id="adminUsername" name="username" type="text" placeholder="Enter username" autocomplete="username" required></div></div><div class="admin-field"><label for="adminPassword">Password</label><div class="admin-input"><i class="fas fa-lock"></i><input id="adminPassword" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required><button class="password-toggle" id="passwordToggle" type="button" aria-label="Show password"><i class="fas fa-eye"></i></button></div></div><button class="admin-submit" type="submit">Sign In <i class="fas fa-arrow-right-to-bracket"></i></button><p class="admin-note" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p></form><div class="admin-back"><a href="index.html"><i class="fas fa-arrow-left"></i> Back to website</a></div></section></main>
  <script>var password=document.getElementById('adminPassword');document.getElementById('passwordToggle').addEventListener('click',function(){var show=password.type==='password';password.type=show?'text':'password';this.setAttribute('aria-label',show?'Hide password':'Show password');this.innerHTML='<i class="fas fa-eye'+(show?'-slash':'')+'"></i>';});</script>
</body>
</html>
