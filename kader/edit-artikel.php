<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_login();

$title = 'Ubah Artikel';
$active = 'artikel-saya';
$db = new Database();
$cfg = form_config('artikel-kader');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$edit = $db->get('berita', ['id' => $id]);
if (!$edit || (int)$edit['user_id'] !== (int)uid()) {
  header('location: artikel-saya.php'); exit;
}
$pesan = form_simpan($db, $cfg);

include __DIR__ . '/../layout/header.php';
form_tampil($cfg, $edit, $pesan, 'edit-artikel.php?id=' . $id);
include __DIR__ . '/../layout/footer.php';
