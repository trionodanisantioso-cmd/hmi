<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Tambah Struktur';
$active = 'tambah-struktur';
$db = new Database();
$cfg = form_config('struktur');
$pesan = form_simpan($db, $cfg);

include __DIR__ . '/../layout/header.php';
form_tampil($cfg, null, $pesan, 'tambah-struktur.php');
include __DIR__ . '/../layout/footer.php';