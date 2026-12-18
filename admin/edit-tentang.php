<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Edit Tentang HMI';
$active = 'edit-tentang';
$db = new Database();
$cfg = form_config('tentang');
$baris = $db->show('tentang');
$edit = $baris[0] ?? null;
if (!$edit) { header('location: ../tentang.php'); exit; }
$pesan = form_simpan($db, $cfg);

include __DIR__ . '/../layout/header.php';
form_tampil($cfg, $edit, $pesan, 'edit-tentang.php');
include __DIR__ . '/../layout/footer.php';