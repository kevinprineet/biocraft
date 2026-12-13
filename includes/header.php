<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'BioCraft') ?> · BioCraft</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="nav">
  <a href="index.php" class="brand"><span class="logo">B</span> BioCraft</a>
  <div class="nav-links">
    <?php if (is_logged_in()): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="create.php" class="btn btn-sm">+ New</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php" class="btn btn-sm">Get started</a>
    <?php endif; ?>
  </div>
</nav>
<main class="container">
<?= flash() ?>