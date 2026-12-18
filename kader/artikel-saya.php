<?php
define('BASE', '../');
require_once __DIR__ . '/../inc/auth.php';
require_login();

$title = 'Artikel Saya';
$active = 'artikel-saya';
$db = new Database();
$uid = uid();

if (isset($_GET['hapus'])) {
  $id = (int)$_GET['hapus'];
  $a = $db->get('berita', ['id' => $id]);
  if ($a && (int)$a['user_id'] === (int)$uid) {
    if (!empty($a['gambar'])) form_hapus_file(['upload' => 'artikel'], $a['gambar']);
    $db->del('berita', ['id' => $id]);
    flash('Artikel dihapus.');
  }
  header('location: artikel-saya.php'); exit;
}

$rows = $db->getWhere('berita', ['user_id' => $uid]);

include __DIR__ . '/../layout/header.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Artikel Saya</h3>
    <div class="card-tools"><a href="tambah-artikel.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Artikel</a></div>
  </div>
  <div class="card-body p-0">
    <?php if (count($rows) === 0): ?>
      <p class="p-3 text-body-secondary mb-0">Kamu belum menulis artikel.</p>
    <?php else: ?>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Judul</th><th>Tanggal</th><th>Gambar</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $a): ?>
            <tr>
              <td><strong><?php echo e($a['judul']); ?></strong><br><small class="text-body-secondary"><?php echo e(mb_substr(strip_tags($a['isi'] ?? ''), 0, 100)); ?>...</small></td>
              <td><?php echo e($a['tanggal'] ?? ''); ?></td>
              <td><?php preview_file($a['gambar'] ?? '', (int)$a['id'], '../', $a['judul'], 'artikel', true); ?></td>
              <td>
                <a href="edit-artikel.php?id=<?php echo (int)$a['id']; ?>" class="btn btn-primary btn-sm">Ubah</a>
                <a href="?hapus=<?php echo (int)$a['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
