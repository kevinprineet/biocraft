<?php
require_once 'includes/auth.php';
require_login();
$id = (int)($_GET['id'] ?? 0);

$s = $pdo->prepare('SELECT * FROM biodata WHERE id = ? AND user_id = ?');
$s->execute([$id, $_SESSION['user_id']]);
$rec = $s->fetch();
if (!$rec) { http_response_code(404); exit('Bio-data not found.'); }

if (($_SESSION['old_id'] ?? null) === $id && !empty($_SESSION['old'])) {
    $rec = array_merge($rec, $_SESSION['old']);
}
unset($_SESSION['old'], $_SESSION['old_id']);
include 'includes/form.php';