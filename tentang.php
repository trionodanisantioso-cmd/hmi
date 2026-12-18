<?php
require_once __DIR__ . '/inc/auth.php';
$title = 'Tentang HMI';
$active = 'tentang';

$db = new Database();
$baris = $db->show('tentang');
$tentang = $baris[0] ?? null;

include __DIR__ . '/layout/header.php';
?>
<div class="card">
  <div class="card-header"><h3 class="card-title"><?php echo e($tentang['judul'] ?? 'Tentang HMI'); ?></h3></div>
  <div class="card-body">
    <?php if (!empty($tentang['isi'])): ?>
      <?php echo nl2br(e($tentang['isi'])); ?>
    <?php else: ?>
      <p class="text-body-secondary mb-0">Belum ada deskripsi Tentang HMI.</p>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>
