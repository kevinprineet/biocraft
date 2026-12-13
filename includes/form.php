<?php
require_once __DIR__ . '/auth.php';
require_login();

$fonts = ['Arial', 'Times New Roman', 'Courier New', 'DejaVu Sans'];
$def = [
  'title'=>'My Bio-data', 'full_name'=>$_SESSION['user_name'] ?? '', 'dob'=>'', 'gender'=>'',
  'phone'=>'', 'email'=>'', 'address'=>'', 'objective'=>'', 'education'=>'[]', 'skills'=>'',
  'projects'=>'[]', 'achievements'=>'', 'hobbies'=>'', 'photo'=>null, 'template'=>'classic',
  'font'=>'Arial', 'font_size'=>14, 'text_color'=>'#1f2937', 'bg_color'=>'#ffffff', 'align'=>'left'
];
$d = array_merge($def, array_filter($rec ?? [], fn($v) => $v !== null));
if (!in_array($d['font'], $fonts, true)) $d['font'] = 'Arial';

$edu = json_decode($d['education'], true); if (!$edu) $edu = [[]];
$prj = json_decode($d['projects'], true);  if (!$prj) $prj = [[]];

function sel($a, $b) { return $a === $b ? 'selected' : ''; }

function edu_row($r = []) { ob_start(); ?>
  <div class="row-card" data-row>
    <button type="button" class="btn-x" data-remove title="Remove">✕</button>
    <div class="grid-2">
      <label>Degree / Course<input name="edu_degree[]" value="<?= e($r['degree'] ?? '') ?>" placeholder="B.E. in ECE"></label>
      <label>College / School<input name="edu_inst[]" value="<?= e($r['inst'] ?? '') ?>"></label>
      <label>Year<input name="edu_year[]" value="<?= e($r['year'] ?? '') ?>" placeholder="2022 - 2026"></label>
      <label>Score / CGPA<input name="edu_score[]" value="<?= e($r['score'] ?? '') ?>" placeholder="8.5 CGPA"></label>
    </div>
  </div>
<?php return ob_get_clean(); }

function proj_row($r = []) { ob_start(); ?>
  <div class="row-card" data-row>
    <button type="button" class="btn-x" data-remove title="Remove">✕</button>
    <div class="grid-2">
      <label>Project title<input name="proj_title[]" value="<?= e($r['title'] ?? '') ?>"></label>
      <label>Technologies<input name="proj_tech[]" value="<?= e($r['tech'] ?? '') ?>" placeholder="Arduino, C++"></label>
    </div>
    <label>Description<textarea name="proj_desc[]" rows="2"><?= e($r['desc'] ?? '') ?></textarea></label>
  </div>
<?php return ob_get_clean(); }

$pageTitle = $id ? 'Edit bio-data' : 'New bio-data';
include __DIR__ . '/header.php';
?>
<form id="bioForm" method="post" action="save.php" enctype="multipart/form-data">
<?= csrf_field() ?>
<input type="hidden" name="id" value="<?= (int)$id ?>">

<div class="editor">
 <div class="editor-form">

  <div class="card">
    <h3>Basic details</h3>
    <label>Bio-data title<input name="title" value="<?= e($d['title']) ?>" maxlength="120" required></label>
    <div class="grid-2">
      <label>Full name *<input name="full_name" value="<?= e($d['full_name']) ?>" maxlength="120" required></label>
      <label>Date of birth<input type="date" name="dob" value="<?= e($d['dob']) ?>" max="<?= date('Y-m-d') ?>"></label>
      <label>Gender
        <select name="gender">
          <option value="">Select</option>
          <?php foreach (['Male','Female','Other'] as $g): ?>
            <option <?= sel($d['gender'], $g) ?>><?= $g ?></option>
          <?php endforeach; ?>
        </select></label>
      <label>Phone<input name="phone" value="<?= e($d['phone']) ?>" placeholder="+91 98765 43210"></label>
    </div>
    <label>Email<input type="email" name="email" value="<?= e($d['email']) ?>"></label>
    <label>Address<textarea name="address" rows="2"><?= e($d['address']) ?></textarea></label>
    <label>Profile photo (JPG or PNG, max 2 MB)
      <input type="file" name="photo" id="photo" accept="image/png,image/jpeg"></label>
    <?php if ($d['photo']): ?>
      <label style="font-weight:400"><input type="checkbox" name="remove_photo" id="remove_photo" value="1" style="width:auto"> Remove current photo</label>
    <?php endif; ?>
  </div>

  <div class="card">
    <h3>Career objective</h3>
    <textarea name="objective" rows="3"><?= e($d['objective']) ?></textarea>
  </div>

  <div class="card">
    <div class="page-head" style="margin:0 0 .6rem"><h3>Education</h3>
      <button type="button" class="btn btn-sm btn-ghost" data-add="edu">+ Add</button></div>
    <div class="rows" id="edu-rows"><?php foreach ($edu as $r) echo edu_row($r); ?></div>
    <template id="tpl-edu"><?= edu_row() ?></template>

    <details class="cgpa">
      <summary>🧮 CGPA calculator</summary>
      <p class="muted">Enter semester SGPA and credits as <code>sgpa:credits</code>, separated by commas.
        Example: <code>8.5:24, 9.1:22, 8.8:23</code></p>
      <input id="cgpaIn" placeholder="8.5:24, 9.1:22">
      <div class="actions" style="margin-top:.6rem">
        <button type="button" class="btn btn-sm" id="cgpaBtn">Calculate</button>
        <button type="button" class="btn btn-sm btn-ghost" id="cgpaUse" style="display:none">Use in first education row</button>
      </div>
      <p id="cgpaOut" style="font-weight:600"></p>
    </details>
  </div>

  <div class="card">
    <h3>Technical skills</h3>
    <textarea name="skills" rows="2" placeholder="C, Python, Arduino, MySQL"><?= e($d['skills']) ?></textarea>
    <p class="muted">Separate skills with commas.</p>
  </div>

  <div class="card">
    <div class="page-head" style="margin:0 0 .6rem"><h3>Projects</h3>
      <button type="button" class="btn btn-sm btn-ghost" data-add="proj">+ Add</button></div>
    <div class="rows" id="proj-rows"><?php foreach ($prj as $r) echo proj_row($r); ?></div>
    <template id="tpl-proj"><?= proj_row() ?></template>
  </div>

  <div class="card">
    <h3>Achievements and hobbies</h3>
    <label>Achievements (one per line)<textarea name="achievements" rows="3"><?= e($d['achievements']) ?></textarea></label>
    <label>Hobbies (one per line)<textarea name="hobbies" rows="2"><?= e($d['hobbies']) ?></textarea></label>
  </div>

  <div class="card">
    <h3>Style</h3>
    <div class="grid-2">
      <label>Template
        <select name="template">
          <?php foreach (['classic','modern','elegant'] as $t): ?>
            <option value="<?= $t ?>" <?= sel($d['template'], $t) ?>><?= ucfirst($t) ?></option>
          <?php endforeach; ?>
        </select></label>
      <label>Font
        <select name="font">
          <?php foreach ($fonts as $f): ?>
            <option <?= sel($d['font'], $f) ?>><?= e($f) ?></option>
          <?php endforeach; ?>
        </select></label>
      <label>Font size: <output id="fsOut"></output>
        <input type="range" name="font_size" min="10" max="22" value="<?= (int)$d['font_size'] ?>"></label>
      <label>Alignment
        <select name="align">
          <?php foreach (['left','center','right','justify'] as $a): ?>
            <option value="<?= $a ?>" <?= sel($d['align'], $a) ?>><?= ucfirst($a) ?></option>
          <?php endforeach; ?>
        </select></label>
      <label>Text colour<input type="color" name="text_color" value="<?= e($d['text_color']) ?>"></label>
      <label>Background<input type="color" name="bg_color" value="<?= e($d['bg_color']) ?>"></label>
    </div>
  </div>

  <button class="btn btn-block" style="margin-bottom:2rem">💾 Save bio-data</button>
 </div>

 <aside class="editor-preview">
  <div class="card no-print">
    <div class="progress-row"><span>Completeness</span><b id="cpct">0%</b></div>
    <div class="bar"><i id="cbar"></i></div>
  </div>
  <div id="preview" class="paper" data-photo="<?= $d['photo'] ? e('uploads/' . $d['photo']) : '' ?>"></div>
  <button type="button" class="btn btn-ghost no-print" onclick="window.print()">🖨 Print preview</button>
 </aside>
</div>
</form>
<?php include __DIR__ . '/footer.php'; ?>