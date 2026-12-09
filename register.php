<?php
require __DIR__ . '/config.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = valid_patient_input($_POST);
    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO patients (name,email,phone,dob,password_hash) VALUES (?,?,?,?,?)');
            $stmt->execute([trim($_POST['name']), trim($_POST['email']), trim($_POST['phone']), $_POST['dob'], password_hash($_POST['password'], PASSWORD_DEFAULT)]);
            flash('Registration complete. Please sign in.'); header('Location: login.php'); exit;
        } catch (PDOException $e) { $errors[] = $e->getCode() === '23000' ? 'That email is already registered.' : 'Could not save your registration. Check the database connection.'; }
    }
}
page_start('Create patient account');
?>
<section class="auth-layout"><div class="auth-intro"><span class="eyebrow">PATIENT REGISTRATION</span><h1>Your care, made easier.</h1><p>Create an account to find a doctor and manage appointments in one place.</p><div class="trust"><b>✓ Secure patient account</b><b>✓ Appointment management</b><b>✓ Your information stays private</b></div></div><div class="card auth-card"><h2>Create your account</h2><p class="muted">All fields are required.</p><?php if ($errors): ?><div class="error-list"><?php foreach ($errors as $error): ?><div><?=h($error)?></div><?php endforeach; ?></div><?php endif; ?><form method="post" data-validate="patient"><label>Full name<input name="name" required minlength="3" maxlength="30" pattern="[A-Za-z ]{3,30}" value="<?=h((string)($_POST['name']??''))?>" autocomplete="name"></label><label>Email<input name="email" type="email" required value="<?=h((string)($_POST['email']??''))?>" autocomplete="email"></label><label>Mobile number<input name="phone" inputmode="numeric" required pattern="[6-9][0-9]{9}" maxlength="10" value="<?=h((string)($_POST['phone']??''))?>" autocomplete="tel"></label><label>Date of birth<input name="dob" type="date" required value="<?=h((string)($_POST['dob']??''))?>" data-adult-dob></label><label>Password<input name="password" type="password" required minlength="8" autocomplete="new-password" data-password><small>8+ characters, uppercase, number and symbol.</small></label><label>Confirm password<input name="confirm_password" type="password" required autocomplete="new-password" data-confirm-password></label><button class="button full" type="submit">Create account</button></form><p class="form-foot">Already registered? <a href="login.php">Sign in</a></p></div></section>
<?php page_end(); ?>
