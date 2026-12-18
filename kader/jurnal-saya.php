<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_login();

$title = 'Jurnal Saya';
$active = 'jurnal-saya';
$db = new Database();
$uid = uid();

if (isset($_GET['hapus'])) {
  $id = (int)$_GET['hapus'];
  $j = $db->get('jurnal', ['id' => $id]);
  if ($j && (int)$j['user_id'] === (int)$uid) {
    jurnal_hapus_file($j['file'] ?? '');
    $db->del('jurnal', ['id' => $id]);
    flash('Jurnal dihapus.');
  }
  header('location: jurnal-saya.php'); exit;
}

$rows = $db->getWhere('jurnal', ['user_id' => $uid]);

include __DIR__ . '/../layout/header.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Jurnal</h3>
    <div class="card-tools"><a href="upload-jurnal.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Jurnal</a></div>
  </div>
  <div class="card-body p-0">
    <?php if (count($rows) === 0): ?>
      <p class="p-3 text-body-secondary mb-0">Kamu belum mengunggah jurnal.</p>
    <?php else: ?>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Judul</th><th>Status</th><th>File</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><strong><?php echo e($r['judul']); ?></strong><br><small class="text-body-secondary"><?php echo e($r['tanggal'] ?? ''); ?></small></td>
              <td><?php echo e($r['status']); ?></td>
              <td><?php preview_jurnal($r['file'] ?? '', (int)$r['id'], '../', $r['judul']); ?></td>
              <td>
                <a href="edit-jurnal.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-primary btn-sm">Ubah</a>
                <a href="?hapus=<?php echo (int)$r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus jurnal ini?')">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
