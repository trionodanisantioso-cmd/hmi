<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Kelola Agenda';
$active = 'kelola-agenda';
$db = new Database();
$cfg = form_config('agenda');

include __DIR__ . '/../layout/header.php';
crud_list($db, $cfg);
include __DIR__ . '/../layout/footer.php';
