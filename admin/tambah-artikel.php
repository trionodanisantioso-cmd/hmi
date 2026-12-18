<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Tambah Artikel';
$active = 'tambah-artikel';
$db = new Database();
$cfg = form_config('artikel');
$pesan = form_simpan($db, $cfg);

include __DIR__ . '/../layout/header.php';
form_tampil($cfg, null, $pesan, 'tambah-artikel.php');
include __DIR__ . '/../layout/footer.php';