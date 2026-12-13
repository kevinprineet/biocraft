<?php
require_once 'includes/auth.php';
if (is_logged_in()) redirect('dashboard.php');

$errors = []; $name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['confirm'] ?? '';

    if (strlen($name) < 2) $errors[] = 'Enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (strlen($pass) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($pass !== $pass2) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $s = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $s->execute([$email]);
        if ($s->fetch()) {
            $errors[] = 'That email is already registered.';
        } else {
            $s = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $s->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            flash('Account created! Please log in.', 'success');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Register'; include 'includes/header.php';
?>
<div class="auth card">
  <h2>Create your account</h2>
  <?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" novalidate>
    <?= csrf_field() ?>
    <label>Full name<input type="text" name="name" value="<?= e($name) ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Password<input type="password" name="password" minlength="8" required></label>
    <label>Confirm password<input type="password" name="confirm" required></label>
    <button class="btn btn-block">Sign up</button>
  </form>
  <p class="muted">Already registered? <a href="login.php">Log in</a></p>
</div>
<?php include 'includes/footer.php'; ?>