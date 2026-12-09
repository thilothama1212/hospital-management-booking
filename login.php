<?php
require __DIR__ . '/config.php';
if (logged_in()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? '')); $password = (string)($_POST['password'] ?? '');
    if (!preg_match('/^[\w.-]+@[\w-]+\.[A-Za-z]{2,}$/', $email) || $password === '') $error = 'Enter a valid email and password.';
    else { $stmt = db()->prepare('SELECT id,name,password_hash FROM patients WHERE email=?'); $stmt->execute([$email]); $patient = $stmt->fetch();
        if ($patient && password_verify($password, $patient['password_hash'])) { session_regenerate_id(true); $_SESSION['patient_id'] = (int)$patient['id']; $_SESSION['patient_name'] = $patient['name']; header('Location: dashboard.php'); exit; }
        $error = 'Email or password is incorrect.';
    }
}
page_start('Patient sign in'); ?>
<section class="auth-layout"><div class="auth-intro"><span class="eyebrow">CARE THAT FITS YOUR LIFE</span><h1>Welcome back.</h1><p>Sign in to book a visit, review upcoming appointments, or update your patient details.</p><div class="hero-stat"><strong>One less thing</strong><span>Simple, secure appointment booking for your next step in care.</span></div></div><div class="card auth-card login-card"><div class="icon-circle">✚</div><h2>Patient sign in</h2><p class="muted">Use your registered email and password.</p><?php if ($error): ?><div class="error-list"><?=h($error)?></div><?php endif; ?><form method="post" data-validate="login"><label>Email<input type="email" name="email" required value="<?=h((string)($_POST['email']??''))?>" autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="button full" type="submit">Sign in</button></form><p class="form-foot">New to CarePoint? <a href="register.php">Create an account</a></p><p class="form-foot"><a href="admin_login.php">Administrator sign in</a></p></div></section>
<?php page_end(); ?>
