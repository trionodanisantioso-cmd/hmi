<?php
require_once __DIR__ . '/inc/auth.php';
$title = 'Agenda';
$active = 'agenda';

$agenda = [];
try {
  $db = new Database();
  $agenda = $db->sql('SELECT * FROM agenda ORDER BY tanggal, id');
} catch (Throwable $e) {
}

include __DIR__ . '/layout/header.php';
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Jadwal Kegiatan</h3></div>
  <div class="card-body p-0">
    <?php if (count($agenda) === 0): ?>
      <p class="p-3 text-body-secondary mb-0">Belum ada agenda.</p>
    <?php else: ?>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Judul</th><th>Tanggal</th><th>Lokasi</th><th>Keterangan</th><th>Foto</th></tr></thead>
        <tbody>
          <?php foreach ($agenda as $a): ?>
            <tr>
              <td><strong><?php echo e($a['judul']); ?></strong></td>
              <td><?php echo e($a['tanggal'] ?? '-'); ?></td>
              <td><?php echo e($a['lokasi'] ?? '-'); ?></td>
              <td><?php echo e($a['keterangan'] ?? '-'); ?></td>
              <td>
                <?php if (!empty($a['foto'])): ?>
                  <img src="uploads/agenda/<?php echo e(rawurlencode($a['foto'])); ?>" alt="Foto <?php echo e($a['judul']); ?>" style="width:48px;height:48px;object-fit:cover;border-radius:6px">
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
