<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Tambah Jurnal';
$active = 'tambah-jurnal';
$db = new Database();
$cfg = form_config('jurnal');
$pesan = form_simpan($db, $cfg);

include __DIR__ . '/../layout/header.php';
form_tampil($cfg, null, $pesan, 'tambah-jurnal.php');
include __DIR__ . '/../layout/footer.php';