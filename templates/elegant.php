<style>
.bio{font-family:<?= $b['font'] ?>;font-size:<?= $b['size'] ?>px;color:<?= e($b['color']) ?>;text-align:<?= e($b['align']) ?>;line-height:1.45}
.bio .head{text-align:center;margin-bottom:10px}
.bio h1{font-size:2em;font-weight:normal;letter-spacing:3px;margin:6px 0}
.bio .sub{font-size:.9em;margin:2px 0}
.bio h2.sec{text-align:center;font-size:.95em;font-weight:normal;text-transform:uppercase;letter-spacing:4px;margin:18px 0 6px;padding:3px 0;border-top:1px solid #888;border-bottom:1px solid #888}
.bio p{margin:3px 0}
.bio ul{margin:3px 0;padding-left:20px}
.bio img.ph{width:90px;border-radius:0;border:1px solid #bbb}
</style>
<div class="bio">
  <div class="head">
    <?php if ($b['photo']): ?><img class="ph" src="<?= e($b['photo']) ?>" alt=""><?php endif; ?>
    <h1><?= e($b['name']) ?></h1>
    <?php if ($b['meta']): ?><div class="sub"><?= e(implode('  |  ', $b['meta'])) ?></div><?php endif; ?>
    <?php if ($b['address']): ?><div class="sub"><?= nl2br(e($b['address'])) ?></div><?php endif; ?>
  </div>
  <?php include __DIR__ . '/_sections.php'; ?>
</div>