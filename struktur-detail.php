<?php
require_once __DIR__ . '/inc/auth.php';
$title = 'Biografi Pengurus';
$active = 'struktur';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$db = new Database();
$s = $db->get('struktur', ['id' => $id]);
if (!$s) {
  header('location: struktur.php');
  exit;
}

include __DIR__ . '/layout/header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Biografi Pengurus</h3></div>
      <div class="card-body">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
          <div>
            <?php if (!empty($s['foto'])): ?>
              <?php $extFoto = strtolower(pathinfo($s['foto'], PATHINFO_EXTENSION)); ?>
              <?php if (in_array($extFoto, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])): ?>
                <img src="uploads/struktur/<?php echo e(rawurlencode($s['foto'])); ?>" alt="Foto <?php echo e($s['nama']); ?>" class="rounded" style="width:180px;height:180px;object-fit:cover;border:3px solid #008000">
              <?php else: ?>
                <div class="rounded d-flex align-items-center justify-content-center bg-secondary-subtle" style="width:180px;height:180px;border:3px solid #008000"><i class="bi bi-file-earmark fs-1 text-secondary"></i></div>
              <?php endif; ?>
              <div class="mt-2"><?php preview_file($s['foto'], (int)$s['id'], '', $s['nama'], 'struktur'); ?></div>
            <?php else: ?>
              <div class="rounded d-flex align-items-center justify-content-center bg-secondary-subtle" style="width:180px;height:180px;border:3px solid #008000"><i class="bi bi-person-fill fs-1 text-secondary"></i></div>
            <?php endif; ?>
          </div>
          <div>
            <h4 class="mb-1"><?php echo e($s['nama']); ?></h4>
            <p class="text-body-secondary mb-0"><?php echo e($s['jabatan']); ?></p>
          </div>
        </div>
        <hr>
        <h5>Biografi</h5>
        <?php if (!empty($s['biografi'])): ?>
          <p><?php echo nl2br(e($s['biografi'])); ?></p>
        <?php else: ?>
          <p class="text-body-secondary">Belum ada biografi.</p>
        <?php endif; ?>
        <a href="struktur.php" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Kembali ke Struktur</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
