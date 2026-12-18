<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Tambah Agenda';
$active = 'tambah-agenda';
$db = new Database();
$cfg = form_config('agenda');
$pesan = form_simpan($db, $cfg);

include __DIR__ . '/../layout/header.php';
form_tampil($cfg, null, $pesan, 'tambah-agenda.php');
include __DIR__ . '/../layout/footer.php';