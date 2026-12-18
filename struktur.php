<?php
require_once __DIR__ . '/inc/auth.php';
$title = 'Struktur';
$active = 'struktur';

$struktur = [];
try {
  $db = new Database();
  $struktur = $db->sql('SELECT * FROM struktur ORDER BY urutan, id');
} catch (Throwable $e) {
}

include __DIR__ . '/layout/header.php';
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Susunan Pengurus</h3></div>
  <div class="card-body p-0">
    <?php if (count($struktur) === 0): ?>
      <p class="p-3 text-body-secondary mb-0">Belum ada data struktur.</p>
    <?php else: ?>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Jabatan</th><th>Nama</th><th>Foto</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($struktur as $s): ?>
            <tr>
              <td><?php echo e($s['jabatan']); ?></td>
              <td><?php echo e($s['nama']); ?></td>
              <td><?php preview_file($s['foto'] ?? '', (int)$s['id'], '', $s['nama'], 'struktur', true); ?></td>
              <td><a href="struktur-detail.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-primary btn-sm">Lihat Biografi</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>
