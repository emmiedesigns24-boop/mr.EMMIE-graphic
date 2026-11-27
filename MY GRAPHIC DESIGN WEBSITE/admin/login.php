<?php
require_once dirname(__DIR__).'/php/config.php';
$error='';
if(isLoggedIn()){header('Location: index.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){$u=trim($_POST['username']??'');$p=$_POST['password']??'';$stmt=$db->prepare("SELECT * FROM users WHERE username=?");$stmt->execute([$u]);$user=$stmt->fetch(PDO::FETCH_ASSOC);if($user&&password_verify($p,$user['password'])){$_SESSION['admin_id']=$user['id'];$_SESSION['admin_name']=$user['username'];header('Location: index.php');exit;}else{$error='Incorrect username or password.';}}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sign in - MR. EMMIE</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <script>
        if (localStorage.getItem('mremmie-admin-theme') === 'dark') {
            document.documentElement.classList.add('admin-theme-loading');
            document.addEventListener('DOMContentLoaded', () => document.body.classList.add('admin-dark'));
        }
    </script>
</head>
<body class="login-shell">
<button class="theme-toggle login-theme-toggle" type="button" id="themeToggle" aria-label="Switch to dark mode" aria-pressed="false">
    <span class="theme-icon">☾</span><span class="theme-label">Dark</span>
</button>
<main class="login-layout">
    <section class="login-brand-panel">
        <img src="../images/logo.png" alt="MR. EMMIE">
        <div><p class="eyebrow">Owner access</p><h1>MR. EMMIE</h1><span>Creative Studio Management</span></div>
    </section>
    <section class="login-form-panel">
        <form class="login-card" method="post">
            <div class="login-heading"><p class="eyebrow">Secure sign in</p><h2>Welcome back</h2><span>Enter your administrator credentials.</span></div>
            <?php if($error):?><p class="login-error"><?=h($error)?></p><?php endif?>
            <label class="login-field">Username<input name="username" autocomplete="username" required></label>
            <label class="login-field">Password<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="primary-button login-button">Sign in</button>
        </form>
    </section>
</main>
<script>
const themeToggle = document.getElementById('themeToggle');
function applyTheme(theme) {
    const dark = theme === 'dark';
    document.body.classList.toggle('admin-dark', dark);
    themeToggle.setAttribute('aria-pressed', dark ? 'true' : 'false');
    themeToggle.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
    themeToggle.querySelector('.theme-icon').textContent = dark ? '☀' : '☾';
    themeToggle.querySelector('.theme-label').textContent = dark ? 'Light' : 'Dark';
}
const savedTheme = localStorage.getItem('mremmie-admin-theme');
applyTheme(savedTheme === 'dark' ? 'dark' : 'light');
themeToggle.addEventListener('click', () => {
    const nextTheme = document.body.classList.contains('admin-dark') ? 'light' : 'dark';
    localStorage.setItem('mremmie-admin-theme', nextTheme);
    applyTheme(nextTheme);
});
</script>
</body>
</html>