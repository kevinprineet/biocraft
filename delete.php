<?php
require_once 'includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
csrf_check();

$id = (int)($_POST['id'] ?? 0);
$s = $pdo->prepare('SELECT photo FROM biodata WHERE id = ? AND user_id = ?');
$s->execute([$id, $_SESSION['user_id']]);
$row = $s->fetch();

if ($row) {
    if ($row['photo']) @unlink(__DIR__ . '/uploads/' . basename($row['photo']));
    $pdo->prepare('DELETE FROM biodata WHERE id = ? AND user_id = ?')->execute([$id, $_SESSION['user_id']]);
    flash('Bio-data deleted.', 'success');
}
redirect('dashboard.php');