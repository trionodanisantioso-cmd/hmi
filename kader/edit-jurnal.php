<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_login();

$title = 'Edit Jurnal';
$active = 'edit-jurnal';
$db = new Database();
$uid = uid();
$pesan = '';

$id = isset($_GET['id']) ? (int)$_GET['id'] : (!empty($_POST['id']) ? (int)$_POST['id'] : 0);
$jurnal = $id ? $db->get('jurnal', ['id' => $id]) : null;
if (!$jurnal || (int)$jurnal['user_id'] !== (int)$uid) {
  header('location: jurnal-saya.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_check()) {
  $pesan = 'Token tidak valid. Silakan muat ulang halaman.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul = trim($_POST['judul'] ?? '');
  $deskripsi = trim($_POST['deskripsi'] ?? '');
  if ($judul === '' || $deskripsi === '') {
    $pesan = 'Judul dan deskripsi wajib diisi.';
  } else {
    $data = [
      'judul'     => $judul,
      'deskripsi' => $_POST['deskripsi'] ?? '',
    ];
    $baru = jurnal_upload_file($pesan);
    if ($pesan === '') {
      if ($baru !== '') {
        jurnal_hapus_file($jurnal['file'] ?? '');
        $data['file'] = $baru;
      }
      $db->save('jurnal', $data, ['id' => $id]);
      flash('Jurnal diubah.');
      header('location: jurnal-saya.php');
      exit;
    }
  }
}

include __DIR__ . '/../layout/header.php';
?>
<?php if ($pesan !== ''): ?><div class="alert alert-info"><?php echo e($pesan); ?></div><?php endif; ?>

<div class="card">
  <div class="card-header"><h3 class="card-title">Edit Jurnal</h3></div>
  <form action="edit-jurnal.php?id=<?php echo (int)$id; ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
    <?php echo csrf_input(); ?>
    <div class="card-body">
      <div class="mb-3">
        <label for="judul" class="form-label">Judul Jurnal</label>
        <input type="text" class="form-control" id="judul" name="judul" value="<?php echo e($jurnal['judul']); ?>" required>
      </div>
      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php echo e($jurnal['deskripsi'] ?? ''); ?></textarea>
      </div>
      <div class="mb-3">
        <label for="file" class="form-label">Ganti File (opsional)</label>
        <input type="file" class="form-control" id="file" name="file">
        <?php if (!empty($jurnal['file'])): ?>
          <small class="text-body-secondary">File saat ini: <?php echo e($jurnal['file']); ?></small>
        <?php endif; ?>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
      <a href="jurnal-saya.php" class="btn btn-default">Batal</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
