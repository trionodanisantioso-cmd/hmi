<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_login();

$title = 'Tambah Jurnal';
$active = 'tambah-jurnal';
$pesan = '';
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_check()) {
  $pesan = 'Token tidak valid. Silakan muat ulang halaman.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul = trim($_POST['judul'] ?? '');
  $deskripsi = trim($_POST['deskripsi'] ?? '');

  if ($judul === '' || $deskripsi === '') {
    $pesan = 'Judul dan deskripsi wajib diisi.';
  } else {
    $namaFile = jurnal_upload_file($pesan);
    if ($pesan === '' && $namaFile === '') $pesan = 'Pilih file jurnal terlebih dahulu.';
    if ($pesan === '') {
      $db->insert('jurnal', [
        'user_id'   => uid(),
        'judul'     => $judul,
        'deskripsi' => $deskripsi,
        'file'      => $namaFile,
        'status'    => 'diterbitkan',
      ]);
      flash('Jurnal ditambah dan langsung tampil di Artikel / Jurnal.');
      header('location: jurnal-saya.php');
      exit;
    }
  }
}

include __DIR__ . '/../layout/header.php';
?>
<?php if ($pesan !== ''): ?><div class="alert alert-info"><?php echo e($pesan); ?></div><?php endif; ?>

<div class="card">
  <div class="card-header"><h3 class="card-title">Tambah Jurnal</h3></div>
  <form action="upload-jurnal.php" method="post" enctype="multipart/form-data">
    <?php echo csrf_input(); ?>
    <div class="card-body">
      <div class="mb-3">
        <label for="judul" class="form-label">Judul Jurnal</label>
        <input type="text" class="form-control" id="judul" name="judul" required>
      </div>
      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required></textarea>
      </div>
      <div class="mb-3">
        <label for="file" class="form-label">File Jurnal (semua format, maks. 10 MB)</label>
        <input type="file" class="form-control" id="file" name="file" required>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Simpan</button>
      <a href="jurnal-saya.php" class="btn btn-default">Batal</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
