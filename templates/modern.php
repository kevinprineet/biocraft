<style>
.bio{font-family:<?= $b['font'] ?>;font-size:<?= $b['size'] ?>px;color:<?= e($b['color']) ?>;text-align:<?= e($b['align']) ?>;line-height:1.45}
.bio table.head{width:100%;background:#6366f1;color:#ffffff;margin-bottom:8px}
.bio table.head td{padding:16px 18px;color:#ffffff}
.bio h1{font-size:1.9em;margin:0 0 4px;color:#ffffff}
.bio .sub{font-size:.9em;margin:2px 0;color:#ffffff}
.bio h2.sec{font-size:1em;text-transform:uppercase;letter-spacing:1px;margin:16px 0 4px;color:#6366f1;border-bottom:2px solid #6366f1;padding-bottom:2px}
.bio p{margin:3px 0}
.bio ul{margin:3px 0;padding-left:20px}
.bio img.ph{width:90px;border:3px solid #ffffff}
</style>
<div class="bio">
  <table class="head"><tr>
    <?php if ($b['photo']): ?><td width="105" valign="middle"><img class="ph" src="<?= e($b['photo']) ?>" alt=""></td><?php endif; ?>
    <td valign="middle">
      <h1><?= e($b['name']) ?></h1>
      <?php if ($b['meta']): ?><div class="sub"><?= e(implode('  |  ', $b['meta'])) ?></div><?php endif; ?>
      <?php if ($b['address']): ?><div class="sub"><?= nl2br(e($b['address'])) ?></div><?php endif; ?>
    </td>
  </tr></table>
  <?php include __DIR__ . '/_sections.php'; ?>
</div>