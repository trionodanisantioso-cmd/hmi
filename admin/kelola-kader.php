<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Kelola Kader';
$active = 'kelola-kader';
$db = new Database();
$cfg = form_config('kader');

include __DIR__ . '/../layout/header.php';
crud_list($db, $cfg);
include __DIR__ . '/../layout/footer.php';
