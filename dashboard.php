<?php
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
require_login();

$s = $pdo->prepare('SELECT * FROM biodata WHERE user_id = ? ORDER BY updated_at DESC');
$s->execute([$_SESSION['user_id']]);
$items = $s->fetchAll();

$last = !empty($_SESSION['last_login'])
    ? date('d M Y, h:i A', strtotime($_SESSION['last_login']))
    : 'This is your first login';

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>
<div class="page-head">
  <div>
    <h2>Hi, <?= e($_SESSION['user_name']) ?> 👋</h2>
    <p class="muted">Last login: <?= e($last) ?></p>
  </div>
  <a href="create.php" class="btn">+ New bio-data</a>
</div>

<div class="stats">
  <div class="card stat"><span class="muted">Total bio-data</span><b><?= count($items) ?></b></div>
  <div class="card stat"><span class="muted">Best completeness</span>
    <b><?= $items ? max(array_map('completeness', $items)) : 0 ?>%</b></div>
</div>

<?php if (!$items): ?>
  <div class="card" style="text-align:center;padding:3rem 1rem">
    <h3>No bio-data yet</h3>
    <p class="muted">Create your first one in a few minutes.</p>
    <a href="create.php" class="btn">Create now</a>
  </div>
<?php else: ?>
  <div class="grid-3">
  <?php foreach ($items as $b): $pct = completeness($b); ?>
    <div class="card bio-card">
      <div>
        <h3><?= e($b['title']) ?></h3>
        <span class="tag"><?= e(ucfirst($b['template'])) ?></span>
        <span class="muted"> Updated <?= e(date('d M Y', strtotime($b['updated_at']))) ?></span>
      </div>
      <div>
        <div class="progress-row"><span class="muted">Completeness</span><b><?= $pct ?>%</b></div>
        <div class="bar"><i style="width:<?= $pct ?>%"></i></div>
      </div>
      <div class="actions">
        <a class="btn btn-sm btn-ghost" href="preview.php?id=<?= (int)$b['id'] ?>">Preview</a>
        <a class="btn btn-sm btn-ghost" href="edit.php?id=<?= (int)$b['id'] ?>">Edit</a>
        <a class="btn btn-sm" href="download.php?id=<?= (int)$b['id'] ?>">PDF</a>
        <form method="post" action="delete.php" data-confirm="Delete this bio-data permanently?">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>