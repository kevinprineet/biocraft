<?php
require_once 'includes/auth.php';
if (is_logged_in()) redirect('dashboard.php');

$error = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $s = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $s->execute([$email]);
    $u = $s->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']    = (int)$u['id'];
        $_SESSION['user_name']  = $u['name'];
        $_SESSION['last_login'] = $u['last_login'];   // previous login, shown on dashboard
        $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$u['id']]);
        redirect('dashboard.php');
    }
    $error = 'Invalid email or password.';
}
$pageTitle = 'Login'; include 'includes/header.php';
?>
<div class="auth card">
  <h2>Welcome back</h2>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="btn btn-block">Log in</button>
  </form>
  <p class="muted">New here? <a href="register.php">Create an account</a></p>
</div>
<?php include 'includes/footer.php'; ?>