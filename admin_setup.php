<?php
require __DIR__ . '/config.php';
if (db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn() > 0) { flash('An administrator is already set up. Please sign in.'); header('Location: admin_login.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') { $username=trim((string)($_POST['username']??''));$password=(string)($_POST['password']??'');$confirm=(string)($_POST['confirm_password']??'');
 if(!preg_match('/^[A-Za-z0-9_]{4,50}$/',$username))$error='Username must be 4–50 letters, numbers, or underscores.';
 elseif(!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/',$password))$error='Password needs 8+ characters, uppercase, number, and symbol.';
 elseif($password!==$confirm)$error='Passwords do not match.';
 else { $stmt=db()->prepare('INSERT INTO admin_users(username,password_hash) VALUES(?,?)');$stmt->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);flash('Administrator account created. Sign in to manage the portal.');header('Location: admin_login.php');exit; }
}
page_start('Initial administrator setup'); ?>
<div class="card auth-card admin-auth"><span class="eyebrow">ONE-TIME SETUP</span><h2>Create administrator account</h2><p class="muted">This setup is available only until the first administrator is created.</p><?php if($error): ?><div class="error-list"><?=h($error)?></div><?php endif; ?><form method="post"><label>Admin username<input name="username" required minlength="4" maxlength="50" pattern="[A-Za-z0-9_]{4,50}"></label><label>Password<input type="password" name="password" required minlength="8"></label><label>Confirm password<input type="password" name="confirm_password" required minlength="8"></label><button class="button full">Create administrator</button></form><p class="form-foot"><a href="login.php">Patient portal</a></p></div><?php page_end(); ?>
