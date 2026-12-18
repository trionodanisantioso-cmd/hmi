<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Ubah Struktur';
$active = 'edit-struktur';
$db = new Database();
$cfg = form_config('struktur');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$edit = $db->get($cfg['tabel'], ['id' => $id]);
if (!$edit) { header('location: ' . $cfg['kembali']); exit; }
$akun = null;
if (!empty($cfg['akun']) && !empty($edit['user_id'])) $akun = $db->get('users', ['id' => $edit['user_id']]);
$pesan = form_simpan($db, $cfg);

include __DIR__ . '/../layout/header.php';
form_tampil($cfg, $edit, $pesan, 'edit-struktur.php?id=' . $id, $akun);
include __DIR__ . '/../layout/footer.php';