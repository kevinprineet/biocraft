<?php
require_once 'includes/auth.php';
require_once 'includes/render.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare('SELECT * FROM biodata WHERE id = ? AND user_id = ?');
$s->execute([$id, $_SESSION['user_id']]);
$rec = $s->fetch();
if (!$rec) { http_response_code(404); exit('Bio-data not found.'); }

$b   = bio_prepare($rec, false);
$tpl = bio_template($rec);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Preview · <?= e($rec['title']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body{background:#e5e7eb}
    .toolbar{display:flex;gap:.6rem;flex-wrap:wrap;justify-content:center;padding:1rem}
    .sheet{max-width:794px;margin:0 auto 2rem;padding:40px;box-shadow:0 10px 30px rgba(0,0,0,.12);
           overflow-wrap:break-word;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    @page{margin:15mm}
    @media print{
      body{background:none}
      .sheet{margin:0;padding:0;box-shadow:none;max-width:none}
    }
  </style>
</head>
<body>
  <div class="toolbar no-print">
    <a class="btn btn-sm btn-ghost" href="dashboard.php">← Dashboard</a>
    <a class="btn btn-sm btn-ghost" href="edit.php?id=<?= (int)$rec['id'] ?>">Edit</a>
    <button class="btn btn-sm btn-ghost" onclick="window.print()">🖨 Print</button>
    <a class="btn btn-sm" href="download.php?id=<?= (int)$rec['id'] ?>">Download PDF</a>
  </div>
  <div class="sheet" style="background:<?= e($b['bg']) ?>">
    <?php include "templates/$tpl.php"; ?>
  </div>
</body>
</html>