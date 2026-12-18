<?php
require_once __DIR__ . '/inc/auth.php';
$title = 'Pencarian';
$active = 'cari';

$q = trim($_GET['q'] ?? '');
$jenis = $_GET['jenis'] ?? 'semua';
if (!in_array($jenis, ['semua', 'artikel', 'jurnal', 'agenda', 'struktur'])) $jenis = 'semua';

$artikel = [];
$jurnal = [];
$agenda = [];
$struktur = [];

if ($q !== '') {
  try {
    $db = new Database();
    $like = '%' . mb_substr($q, 0, 100) . '%';
    if ($jenis === 'semua' || $jenis === 'artikel') {
      $artikel = $db->sql("SELECT * FROM berita WHERE judul LIKE ? OR isi LIKE ? ORDER BY tanggal DESC", [$like, $like]);
    }
    if ($jenis === 'semua' || $jenis === 'jurnal') {
      $jurnal = $db->sql("SELECT * FROM jurnal WHERE status='diterbitkan' AND (judul LIKE ? OR deskripsi LIKE ?) ORDER BY tanggal DESC", [$like, $like]);
    }
    if ($jenis === 'semua' || $jenis === 'agenda') {
      $agenda = $db->sql("SELECT * FROM agenda WHERE judul LIKE ? OR keterangan LIKE ? OR lokasi LIKE ? ORDER BY tanggal, id", [$like, $like, $like]);
    }
    if ($jenis === 'semua' || $jenis === 'struktur') {
      $struktur = $db->sql("SELECT * FROM struktur WHERE jabatan LIKE ? OR nama LIKE ? ORDER BY urutan, id", [$like, $like]);
    }
  } catch (Throwable $e) {
  }
}

$total = count($artikel) + count($jurnal) + count($agenda) + count($struktur);

include __DIR__ . '/layout/header.php';
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Cari Artikel, Jurnal, Agenda &amp; Struktur</h3></div>
  <div class="card-body">
    <form action="cari.php" method="get" class="row g-2 align-items-center">
      <div class="col-md-8">
        <input type="search" name="q" class="form-control" placeholder="Masukkan kata kunci..." value="<?php echo e($q); ?>" required>
      </div>
      <div class="col-md-3">
        <select name="jenis" class="form-select">
          <option value="semua" <?php echo $jenis === 'semua' ? 'selected' : ''; ?>>Semua</option>
          <option value="artikel" <?php echo $jenis === 'artikel' ? 'selected' : ''; ?>>Artikel</option>
          <option value="jurnal" <?php echo $jenis === 'jurnal' ? 'selected' : ''; ?>>Jurnal</option>
          <option value="agenda" <?php echo $jenis === 'agenda' ? 'selected' : ''; ?>>Agenda</option>
          <option value="struktur" <?php echo $jenis === 'struktur' ? 'selected' : ''; ?>>Struktur</option>
        </select>
      </div>
      <div class="col-md-1 d-grid"><button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button></div>
    </form>
  </div>
</div>

<?php if ($q === ''): ?>
  <div class="card mt-3"><div class="card-body text-body-secondary">Masukkan kata kunci untuk mencari artikel, jurnal, agenda, atau struktur organisasi.</div></div>
<?php else: ?>
  <p class="mt-3 text-body-secondary">Hasil pencarian untuk <strong><?php echo e($q); ?></strong>: <?php echo (int)$total; ?> data ditemukan.</p>

  <div class="card mt-2">
    <div class="card-header"><h3 class="card-title">Artikel (<?php echo count($artikel); ?>)</h3></div>
    <div class="card-body p-0">
      <?php if (count($artikel) === 0): ?><p class="p-3 text-body-secondary mb-0">Tidak ada artikel yang cocok.</p><?php else: ?>
        <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Judul</th><th>Tanggal</th></tr></thead><tbody>
          <?php foreach ($artikel as $a): ?>
            <tr><td><strong><?php echo e($a['judul']); ?></strong><br><small class="text-body-secondary"><?php echo e(mb_substr(strip_tags($a['isi'] ?? ''), 0, 120)); ?>...</small></td><td><?php echo e($a['tanggal'] ?? ''); ?></td></tr>
          <?php endforeach; ?>
        </tbody></table></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="card mt-3">
    <div class="card-header"><h3 class="card-title">Jurnal (<?php echo count($jurnal); ?>)</h3></div>
    <div class="card-body p-0">
      <?php if (count($jurnal) === 0): ?><p class="p-3 text-body-secondary mb-0">Tidak ada jurnal yang cocok.</p><?php else: ?>
        <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Judul</th><th>Deskripsi</th><th>File</th></tr></thead><tbody>
          <?php foreach ($jurnal as $j): ?>
            <tr>
              <td><strong><?php echo e($j['judul']); ?></strong></td>
              <td><?php echo e($j['deskripsi'] ?? '-'); ?></td>
              <td><?php preview_jurnal($j['file'] ?? '', (int)$j['id'], '', $j['judul']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="card mt-3">
    <div class="card-header"><h3 class="card-title">Agenda (<?php echo count($agenda); ?>)</h3></div>
    <div class="card-body p-0">
      <?php if (count($agenda) === 0): ?><p class="p-3 text-body-secondary mb-0">Tidak ada agenda yang cocok.</p><?php else: ?>
        <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Judul</th><th>Tanggal</th><th>Lokasi</th><th>Keterangan</th></tr></thead><tbody>
          <?php foreach ($agenda as $a): ?>
            <tr><td><strong><?php echo e($a['judul']); ?></strong></td><td><?php echo e($a['tanggal'] ?? '-'); ?></td><td><?php echo e($a['lokasi'] ?? '-'); ?></td><td><?php echo e($a['keterangan'] ?? '-'); ?></td></tr>
          <?php endforeach; ?>
        </tbody></table></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="card mt-3">
    <div class="card-header"><h3 class="card-title">Struktur Organisasi (<?php echo count($struktur); ?>)</h3></div>
    <div class="card-body p-0">
      <?php if (count($struktur) === 0): ?><p class="p-3 text-body-secondary mb-0">Tidak ada struktur yang cocok.</p><?php else: ?>
        <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Jabatan</th><th>Nama</th><th>Foto</th><th>Aksi</th></tr></thead><tbody>
          <?php foreach ($struktur as $s): ?>
            <tr>
              <td><?php echo e($s['jabatan']); ?></td>
              <td><strong><?php echo e($s['nama']); ?></strong></td>
              <td><?php preview_file($s['foto'] ?? '', (int)$s['id'], '', $s['nama'], 'struktur', true); ?></td>
              <td><a href="struktur-detail.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-primary btn-sm">Lihat Biografi</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table></div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/layout/footer.php'; ?>
