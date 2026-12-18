<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$title = 'Dashboard Admin';
$active = 'dashboard';
include __DIR__ . '/../layout/header.php';
?>
<p class="text-body-secondary">Sebagai admin kamu dapat mengelola seluruh data: kader, artikel, jurnal, agenda, dan struktur.</p>

<div class="row g-3">
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-people fs-1 text-primary"></i>
    <h5 class="card-title mt-3">Kelola Kader</h5>
    <p class="card-text">Tambah, ubah, hapus kader beserta akunnya.</p>
    <a href="kelola-kader.php" class="btn btn-primary btn-sm">Buka</a>
  </div></div></div>
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-newspaper fs-1 text-success"></i>
    <h5 class="card-title mt-3">Kelola Artikel</h5>
    <p class="card-text">Kelola artikel yang tampil di publik.</p>
    <a href="kelola-artikel.php" class="btn btn-success btn-sm">Buka</a>
  </div></div></div>
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-journal-check fs-1 text-warning"></i>
    <h5 class="card-title mt-3">Kelola Jurnal</h5>
    <p class="card-text">Setujui atau tolak jurnal unggahan kader.</p>
    <a href="kelola-jurnal.php" class="btn btn-warning btn-sm">Buka</a>
  </div></div></div>
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-calendar-check fs-1 text-danger"></i>
    <h5 class="card-title mt-3">Kelola Agenda</h5>
    <p class="card-text">Atur jadwal kegiatan komisariat.</p>
    <a href="kelola-agenda.php" class="btn btn-danger btn-sm">Buka</a>
  </div></div></div>
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-diagram-3 fs-1 text-primary"></i>
    <h5 class="card-title mt-3">Kelola Struktur</h5>
    <p class="card-text">Atur susunan pengurus organisasi.</p>
    <a href="kelola-struktur.php" class="btn btn-primary btn-sm">Buka</a>
  </div></div></div>
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-info-circle fs-1 text-success"></i>
    <h5 class="card-title mt-3">Tentang HMI</h5>
    <p class="card-text">Ubah profil, visi, dan misi komisariat.</p>
    <a href="../tentang.php" class="btn btn-success btn-sm">Buka</a>
  </div></div></div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
