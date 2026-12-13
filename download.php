<?php
use Dompdf\Dompdf;
use Dompdf\Options;

require_once 'includes/auth.php';
require_once 'includes/render.php';
require_login();

// Works with the Composer install or the manual zip install
if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} elseif (is_file(__DIR__ . '/dompdf/autoload.inc.php')) {
    require_once __DIR__ . '/dompdf/autoload.inc.php';
} else {
    exit('Dompdf is not installed. Follow the setup guide, step 4.');
}

$id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare('SELECT * FROM biodata WHERE id = ? AND user_id = ?');
$s->execute([$id, $_SESSION['user_id']]);
$rec = $s->fetch();
if (!$rec) { http_response_code(404); exit('Bio-data not found.'); }

$b   = bio_prepare($rec, true);     // true = embed photo as base64
$tpl = bio_template($rec);

ob_start();
include "templates/$tpl.php";
$body = ob_get_clean();

$html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>'
      . '@page{margin:36px 40px}'
      . 'body{margin:0;background:' . e($b['bg']) . '}'
      . '</style></head><body>' . $body . '</body></html>';

$options = new Options();
$options->set('isRemoteEnabled', false);     // no outside requests
$options->set('chroot', __DIR__);            // PDF can only read files inside this project
$options->set('defaultFont', 'Helvetica');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$file = preg_replace('/[^A-Za-z0-9_-]+/', '_', $rec['title']) ?: 'biodata';
while (ob_get_level()) ob_end_clean();
$dompdf->stream($file . '.pdf', ['Attachment' => true]);
exit;