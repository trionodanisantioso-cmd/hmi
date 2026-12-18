<?php
require_once __DIR__ . '/inc/auth.php';
$title = 'Artikel / Jurnal';
$active = 'artikel';

$berita = [];
$jurnal = [];
try {
  $db = new Database();
  $berita = $db->show('berita');
  $jurnal = $db->getWhere('jurnal', ['status' => 'diterbitkan']);
} catch (Throwable $e) {
}

include __DIR__ . '/layout/header.php';
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Artikel</h3></div>
  <div class="card-body p-0">
    <?php if (count($berita) === 0): ?>
      <p class="p-3 text-body-secondary mb-0">Belum ada artikel.</p>
    <?php else: ?>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Judul</th><th>Jenis</th><th>Tanggal</th><th>File</th></tr></thead>
        <tbody>
          <?php foreach ($berita as $b): ?>
            <tr>
              <td><strong><?php echo e($b['judul']); ?></strong><br><small class="text-body-secondary"><?php echo e(mb_substr(strip_tags($b['isi'] ?? ''), 0, 120)); ?>...</small></td>
              <td><span class="badge" style="background:#008000;color:#ffffff">Artikel</span></td>
              <td><?php echo e($b['tanggal'] ?? ''); ?></td>
              <td>
                <?php if (!empty($b['gambar'])): ?>
                  <?php preview_file($b['gambar'], (int)$b['id'], '', $b['judul'], 'artikel'); ?>
                  <a href="uploads/artikel/<?php echo e(rawurlencode($b['gambar'])); ?>" class="btn btn-success btn-sm" download>Unduh</a>
                <?php else: ?>-<?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
</div>

<div class="card mt-3">
  <div class="card-header"><h3 class="card-title">Jurnal Anggota</h3></div>
  <div class="card-body p-0">
    <?php if (count($jurnal) === 0): ?>
      <p class="p-3 text-body-secondary mb-0">Belum ada jurnal yang diterbitkan.</p>
    <?php else: ?>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Judul</th><th>Jenis</th><th>Tanggal</th><th>File</th></tr></thead>
        <tbody>
          <?php foreach ($jurnal as $j): ?>
            <tr>
              <td>
                <strong><?php echo e($j['judul']); ?></strong>
                <?php if (!empty($j['deskripsi'])): ?>
                  <br><small class="text-body-secondary"><?php echo e($j['deskripsi']); ?></small>
                <?php endif; ?>
              </td>
              <td><span class="badge" style="background:#008000;color:#ffffff">Jurnal</span></td>
              <td><?php echo e($j['tanggal'] ?? '-'); ?></td>
              <td>
                <?php if (!empty($j['file'])): ?>
                  <?php preview_jurnal($j['file'], (int)$j['id'], '', $j['judul']); ?>
                  <a href="uploads/jurnal/<?php echo e(rawurlencode($j['file'])); ?>" class="btn btn-success btn-sm" download>Unduh</a>
                <?php else: ?>-<?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>
