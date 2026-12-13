<?php
// Share of the 13 bio-data items that are filled in (0-100)
function completeness(array $r): int {
    $n = 0;
    foreach (['full_name','dob','gender','phone','email','address',
              'objective','skills','achievements','hobbies','photo'] as $k) {
        if (trim((string)($r[$k] ?? '')) !== '') $n++;
    }
    foreach (['education', 'projects'] as $k) {
        $a = json_decode($r[$k] ?? '[]', true);
        if (is_array($a) && count($a)) $n++;
    }
    return (int)round($n / 13 * 100);
}