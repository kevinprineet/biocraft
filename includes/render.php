<?php
function bio_lines(string $s): array {
    return array_values(array_filter(array_map('trim', preg_split('/\R/', $s))));
}

function bio_template(array $r): string {
    return in_array($r['template'] ?? '', ['classic', 'modern', 'elegant'], true) ? $r['template'] : 'classic';
}

// Turns a database row into clean data for the templates
function bio_prepare(array $r, bool $pdf = false): array {
    $stacks = [
        'Arial'           => "Arial, Helvetica, sans-serif",
        'Times New Roman' => "'Times New Roman', Times, serif",
        'Courier New'     => "'Courier New', Courier, monospace",
        'DejaVu Sans'     => "'DejaVu Sans', sans-serif",
    ];

    // Photo: the PDF embeds it as base64, the browser just links to it
    $photo = '';
    if (!empty($r['photo'])) {
        $path = __DIR__ . '/../uploads/' . basename($r['photo']);
        if (is_file($path)) {
            if ($pdf) {
                $ext   = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $mime  = $ext === 'png' ? 'image/png' : 'image/jpeg';
                $photo = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
            } else {
                $photo = 'uploads/' . basename($r['photo']);
            }
        }
    }

    $meta = array_values(array_filter([
        !empty($r['dob']) ? date('d M Y', strtotime($r['dob'])) : '',
        $r['gender'] ?? '',
        $r['phone'] ?? '',
        $r['email'] ?? '',
    ]));

    return [
        'name'         => trim($r['full_name'] ?? '') ?: 'Your Name',
        'meta'         => $meta,
        'address'      => trim($r['address'] ?? ''),
        'objective'    => trim($r['objective'] ?? ''),
        'education'    => json_decode($r['education'] ?? '[]', true) ?: [],
        'skills'       => array_values(array_filter(array_map('trim', preg_split('/[,\n]/', $r['skills'] ?? '')))),
        'projects'     => json_decode($r['projects'] ?? '[]', true) ?: [],
        'achievements' => bio_lines($r['achievements'] ?? ''),
        'hobbies'      => bio_lines($r['hobbies'] ?? ''),
        'photo'        => $photo,
        'font'         => $stacks[$r['font'] ?? ''] ?? $stacks['Arial'],
        'size'         => max(10, min(22, (int)($r['font_size'] ?? 14))),
        'color'        => $r['text_color'] ?? '#1f2937',
        'bg'           => $r['bg_color'] ?? '#ffffff',
        'align'        => $r['align'] ?? 'left',
    ];
}