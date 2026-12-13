<?php /* expects $b from bio_prepare() */ ?>
<?php if ($b['objective'] !== ''): ?>
  <h2 class="sec">Career Objective</h2>
  <p><?= nl2br(e($b['objective'])) ?></p>
<?php endif; ?>

<?php if ($b['education']): ?>
  <h2 class="sec">Education</h2>
  <?php foreach ($b['education'] as $x):
      $head = array_filter([
          !empty($x['degree']) ? '<b>' . e($x['degree']) . '</b>' : '',
          e($x['inst'] ?? ''),
      ]);
      $line = implode(', ', $head);
      if (!empty($x['year']))  $line .= ' (' . e($x['year']) . ')';
      if (!empty($x['score'])) $line .= ' | ' . e($x['score']); ?>
    <p><?= $line ?></p>
  <?php endforeach; ?>
<?php endif; ?>

<?php if ($b['skills']): ?>
  <h2 class="sec">Technical Skills</h2>
  <p><?= e(implode(' • ', $b['skills'])) ?></p>
<?php endif; ?>

<?php if ($b['projects']): ?>
  <h2 class="sec">Projects</h2>
  <?php foreach ($b['projects'] as $p): ?>
    <p>
      <b><?= e($p['title'] ?? '') ?></b>
      <?php if (!empty($p['tech'])): ?><i>(<?= e($p['tech']) ?>)</i><?php endif; ?>
      <?php if (!empty($p['desc'])): ?><br><?= nl2br(e($p['desc'])) ?><?php endif; ?>
    </p>
  <?php endforeach; ?>
<?php endif; ?>

<?php if ($b['achievements']): ?>
  <h2 class="sec">Achievements</h2>
  <ul><?php foreach ($b['achievements'] as $a): ?><li><?= e($a) ?></li><?php endforeach; ?></ul>
<?php endif; ?>

<?php if ($b['hobbies']): ?>
  <h2 class="sec">Hobbies</h2>
  <ul><?php foreach ($b['hobbies'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?></ul>
<?php endif; ?>