<?php
require_once 'includes/auth.php';
require_login();
$id  = 0;
$rec = (($_SESSION['old_id'] ?? null) === 0) ? ($_SESSION['old'] ?? []) : [];
unset($_SESSION['old'], $_SESSION['old_id']);
include 'includes/form.php';