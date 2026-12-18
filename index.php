<?php
require_once __DIR__ . '/inc/auth.php';
$title = 'Beranda';
$active = 'home';

$agenda = [];
$jurnal = [];
try {
  $db = new Database();
  $agenda = $db->show('agenda');
  $jurnal = $db->getWhere('jurnal', ['status' => 'diterbitkan']);
} catch (Throwable $e) {
}

include __DIR__ . '/layout/header.php';
?>
<div class="row g-3">
  <div class="col-md-6 col-lg-3">
    <div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
      <i class="bi bi-info-circle fs-1 text-primary"></i>
      <h5 class="card-title mt-3">Tentang HMI</h5>
      <p class="card-text">Visi, misi, dan sejarah HMI Komisariat Dakwah &amp; Saintek.</p>
      <a href="tentang.php" class="btn btn-primary btn-sm">Lihat</a>
    </div></div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
      <i class="bi bi-diagram-3 fs-1 text-success"></i>
      <h5 class="card-title mt-3">Struktur</h5>
      <p class="card-text">Susunan pengurus dan struktur organisasi komisariat.</p>
      <a href="struktur.php" class="btn btn-success btn-sm">Lihat</a>
    </div></div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
      <i class="bi bi-book fs-1 text-warning"></i>
      <h5 class="card-title mt-3">Artikel / Jurnal</h5>
      <p class="card-text">Kumpulan tulisan dan jurnal karya anggota.</p>
      <a href="artikel-jurnal.php" class="btn btn-warning btn-sm">Lihat</a>
    </div></div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card h-100"><div class="card-body text-center d-flex flex-column align-items-center">
      <i class="bi bi-calendar-event fs-1 text-danger"></i>
      <h5 class="card-title mt-3">Agenda</h5>
      <p class="card-text">Jadwal kegiatan dan acara yang akan datang.</p>
      <a href="agenda.php" class="btn btn-danger btn-sm">Lihat</a>
    </div></div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header"><h3 class="card-title">Agenda Terbaru</h3></div>
      <div class="card-body p-0">
        <?php if (count($agenda) === 0): ?>
          <p class="p-3 text-body-secondary mb-0">Belum ada agenda.</p>
        <?php else: ?>
          <div class="table-responsive"><table class="table table-hover mb-0">
            <?php foreach (array_slice($agenda, 0, 3) as $a): ?>
              <tr><td><strong><?php echo e($a['judul']); ?></strong><br><small class="text-body-secondary"><?php echo e($a['tanggal'] ?? '-'); ?> &middot; <?php echo e($a['lokasi'] ?? '-'); ?></small></td></tr>
            <?php endforeach; ?>
          </table></div>
        <?php endif; ?>
      </div>
      <div class="card-footer"><a href="agenda.php" class="btn btn-primary btn-sm">Lihat semua agenda</a></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header"><h3 class="card-title">Jurnal Terbaru</h3></div>
      <div class="card-body p-0">
        <?php if (count($jurnal) === 0): ?>
          <p class="p-3 text-body-secondary mb-0">Belum ada jurnal yang diterbitkan.</p>
        <?php else: ?>
          <div class="table-responsive"><table class="table table-hover mb-0">
            <?php foreach (array_slice($jurnal, 0, 3) as $j): ?>
              <tr><td><strong><?php echo e($j['judul']); ?></strong><br><small class="text-body-secondary"><?php echo e($j['tanggal'] ?? ''); ?></small></td></tr>
            <?php endforeach; ?>
          </table></div>
        <?php endif; ?>
      </div>
      <div class="card-footer"><a href="artikel-jurnal.php" class="btn btn-primary btn-sm">Lihat semua jurnal</a></div>
    </div>
  </div>
</div>

<?php if (!is_login()): ?>
  <div class="row mt-3">
    <div class="col-12">
      <div class="card">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div>
            <h5 class="mb-1">Sudah menjadi anggota?</h5>
            <p class="mb-0 text-body-secondary">Masuk untuk menambah profil, upload jurnal, dan melihat menu sesuai peran kamu.</p>
          </div>
          <a href="login.php" class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/layout/footer.php'; ?>
