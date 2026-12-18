<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Tambah Kader';
$active = 'tambah-kader';
$db = new Database();
$cfg = form_config('kader');
$pesan = form_simpan($db, $cfg);

include __DIR__ . '/../layout/header.php';
form_tampil($cfg, null, $pesan, 'tambah-kader.php');
include __DIR__ . '/../layout/footer.php';