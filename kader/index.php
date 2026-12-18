<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_login();

$title = 'Dashboard Kader';
$active = 'dashboard';
include __DIR__ . '/../layout/header.php';
?>
<div class="row g-3">
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-person fs-1 text-primary"></i>
    <h5 class="card-title mt-3">Edit Profil</h5>
    <p class="card-text">Lengkapi foto, nama, dan bio kamu.</p>
    <a href="../profil.php" class="btn btn-primary btn-sm">Buka</a>
  </div></div></div>
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-upload fs-1 text-success"></i>
    <h5 class="card-title mt-3">Tambah Jurnal</h5>
    <p class="card-text">Unggah jurnal karya kamu, langsung tampil di publik.</p>
    <a href="upload-jurnal.php" class="btn btn-success btn-sm">Buka</a>
  </div></div></div>
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-file-earmark-text fs-1 text-warning"></i>
    <h5 class="card-title mt-3">Jurnal Saya</h5>
    <p class="card-text">Lihat jurnal yang pernah kamu unggah.</p>
    <a href="jurnal-saya.php" class="btn btn-warning btn-sm">Buka</a>
  </div></div></div>
  <div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
    <i class="bi bi-newspaper fs-1 text-primary"></i>
    <h5 class="card-title mt-3">Artikel Saya</h5>
    <p class="card-text">Kelola artikel kamu, langsung tampil di publik.</p>
    <a href="artikel-saya.php" class="btn btn-primary btn-sm">Buka</a>
  </div></div></div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
