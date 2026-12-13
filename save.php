<?php
require_once 'includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
csrf_check();

$uid  = (int)$_SESSION['user_id'];
$id   = (int)($_POST['id'] ?? 0);
$back = $id ? "edit.php?id=$id" : 'create.php';

// Users can only touch their own rows
$existing = null;
if ($id) {
    $s = $pdo->prepare('SELECT * FROM biodata WHERE id = ? AND user_id = ?');
    $s->execute([$id, $uid]);
    $existing = $s->fetch();
    if (!$existing) { http_response_code(404); exit('Bio-data not found.'); }
}

function clean($v, $max = 255) { return mb_substr(trim((string)$v), 0, $max); }

function rows(array $map, int $limit = 10): array {
    $out = [];
    $src = $_POST[$map[array_key_first($map)]] ?? [];
    if (!is_array($src)) return [];
    foreach (array_keys($src) as $i) {
        $row = []; $any = false;
        foreach ($map as $key => $field) {
            $v = $_POST[$field][$i] ?? '';
            $v = is_string($v) ? clean($v, $key === 'desc' ? 600 : 150) : '';
            if ($v !== '') $any = true;
            $row[$key] = $v;
        }
        if ($any) $out[] = $row;
        if (count($out) >= $limit) break;
    }
    return $out;
}

$fonts = ['Arial', 'Times New Roman', 'Courier New', 'DejaVu Sans'];
$dob   = clean($_POST['dob'] ?? '', 10);
$color = fn($k, $def) => preg_match('/^#[0-9a-fA-F]{6}$/', $_POST[$k] ?? '') ? $_POST[$k] : $def;

$rec = [
  'title'        => clean($_POST['title'] ?? '', 120) ?: 'My Bio-data',
  'full_name'    => clean($_POST['full_name'] ?? '', 120),
  'dob'          => $dob !== '' ? $dob : null,
  'gender'       => in_array($_POST['gender'] ?? '', ['Male','Female','Other'], true) ? $_POST['gender'] : '',
  'phone'        => clean($_POST['phone'] ?? '', 20),
  'email'        => clean($_POST['email'] ?? '', 150),
  'address'      => clean($_POST['address'] ?? '', 500),
  'objective'    => clean($_POST['objective'] ?? '', 1000),
  'education'    => json_encode(rows(['degree'=>'edu_degree','inst'=>'edu_inst','year'=>'edu_year','score'=>'edu_score']), JSON_UNESCAPED_UNICODE),
  'skills'       => clean($_POST['skills'] ?? '', 500),
  'projects'     => json_encode(rows(['title'=>'proj_title','tech'=>'proj_tech','desc'=>'proj_desc']), JSON_UNESCAPED_UNICODE),
  'achievements' => clean($_POST['achievements'] ?? '', 1500),
  'hobbies'      => clean($_POST['hobbies'] ?? '', 500),
  'photo'        => $existing['photo'] ?? null,
  'template'     => in_array($_POST['template'] ?? '', ['classic','modern','elegant'], true) ? $_POST['template'] : 'classic',
  'font'         => in_array($_POST['font'] ?? '', $fonts, true) ? $_POST['font'] : 'Arial',
  'font_size'    => max(10, min(22, (int)($_POST['font_size'] ?? 14))),
  'text_color'   => $color('text_color', '#1f2937'),
  'bg_color'     => $color('bg_color', '#ffffff'),
  'align'        => in_array($_POST['align'] ?? '', ['left','center','right','justify'], true) ? $_POST['align'] : 'left',
];

// ---- Server-side validation ----
$errors = [];
if (mb_strlen($rec['full_name']) < 2) $errors[] = 'Full name is required.';
if ($rec['email'] !== '' && !filter_var($rec['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is not valid.';
if ($rec['phone'] !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $rec['phone'])) $errors[] = 'Phone number is not valid.';
if ($rec['dob'] !== null) {
    $dt = DateTime::createFromFormat('Y-m-d', $rec['dob']);
    if (!$dt || $dt->format('Y-m-d') !== $rec['dob'] || $dt > new DateTime()) $errors[] = 'Date of birth is not valid.';
}

// ---- Secure photo upload ----
$newExt = null; $tmp = null;
if (!empty($_FILES['photo']['name'])) {
    $f = $_FILES['photo'];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Photo upload failed.';
    } elseif ($f['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Photo must be under 2 MB.';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $newExt = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
        if (!$newExt || !@getimagesize($f['tmp_name'])) $errors[] = 'Photo must be a JPG or PNG image.';
        else $tmp = $f['tmp_name'];
    }
}

if ($errors) {
    $_SESSION['old'] = $rec;
    $_SESSION['old_id'] = $id;
    flash(implode(' • ', $errors), 'error');
    redirect($back);
}

$dir = __DIR__ . '/uploads/';
if ($tmp) {
    $name = bin2hex(random_bytes(16)) . '.' . $newExt;     // random name, never the user's
    if (move_uploaded_file($tmp, $dir . $name)) {
        if (!empty($existing['photo'])) @unlink($dir . basename($existing['photo']));
        $rec['photo'] = $name;
    }
} elseif (!empty($_POST['remove_photo']) && !empty($existing['photo'])) {
    @unlink($dir . basename($existing['photo']));
    $rec['photo'] = null;
}

// ---- Save with prepared statements ----
$cols = array_keys($rec);
if ($id) {
    $set = implode(',', array_map(fn($c) => "`$c` = ?", $cols));
    $pdo->prepare("UPDATE biodata SET $set WHERE id = ? AND user_id = ?")
        ->execute([...array_values($rec), $id, $uid]);
    flash('Bio-data updated.', 'success');
} else {
    $ph = implode(',', array_fill(0, count($cols), '?'));
    $pdo->prepare('INSERT INTO biodata (user_id,`' . implode('`,`', $cols) . "`) VALUES (?,$ph)")
        ->execute([$uid, ...array_values($rec)]);
    flash('Bio-data created.', 'success');
}
redirect('dashboard.php');