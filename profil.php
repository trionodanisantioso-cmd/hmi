<?php
require_once __DIR__ . '/inc/auth.php';
require_login();

$title = 'Profil Saya';
$active = 'profil';
$modeEdit = isset($_GET['edit']);

$db = new Database();
$uid = uid();
$dirFoto = __DIR__ . '/uploads/profil/';
$pesan = '';

$akun = $db->get('users', ['id' => $uid]);
$profil = $db->get('profil', ['user_id' => $uid]);

if (isset($_GET['hapusfoto'])) {
  if ($profil && !empty($profil['foto'])) {
    @unlink($dirFoto . $profil['foto']);
    $db->save('profil', ['foto' => ''], ['id' => $profil['id']]);
    flash('Foto profil dihapus.');
  }
  header('location: profil.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_check()) {
  $pesan = 'Token tidak valid. Silakan muat ulang halaman.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama'] ?? '');
  $nim = trim($_POST['nim'] ?? '');
  $bio = trim($_POST['bio'] ?? '');
  $data = [
    'user_id' => $uid,
    'nama'    => $nama,
    'nim'     => $nim,
    'bio'     => $bio,
  ];

  if ($nama === '' || $nim === '' || $bio === '') {
    $pesan = 'Nama, NIM, dan Bio wajib diisi.';
  } elseif (!$profil && (empty($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK)) {
    $pesan = 'Foto wajib diunggah saat menambah profil.';
  } elseif (!empty($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'svg'])) {
      $pesan = 'Format foto harus JPG, PNG, atau SVG.';
    } elseif ($_FILES['foto']['size'] > 5 * 1024 * 1024) {
      $pesan = 'Ukuran foto maksimal 5 MB.';
    } else {
      if (!is_dir($dirFoto)) mkdir($dirFoto, 0755, true);
      $namaFile = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
      if (move_uploaded_file($_FILES['foto']['tmp_name'], $dirFoto . $namaFile)) $data['foto'] = $namaFile;
      else $pesan = 'Gagal mengunggah foto.';
    }
  }

  if ($pesan === '') {
    if ($profil) $db->save('profil', $data, ['id' => $profil['id']]);
    else $db->insert('profil', $data);
    flash('Profil berhasil disimpan.');
    header('location: profil.php'); exit;
  }
}

$fotoSrc = (!empty($profil['foto']))
  ? 'uploads/profil/' . rawurlencode($profil['foto'])
  : 'assets/img/avatar.png';
$namaTampil = $profil['nama'] ?? $akun['user'] ?? 'Anggota';
$username = $akun['user'] ?? '';

include __DIR__ . '/layout/header.php';
?>
<?php if ($pesan !== ''): ?><div class="alert alert-info"><?php echo e($pesan); ?></div><?php endif; ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <?php if (!$modeEdit): ?>
      <div class="card">
        <div class="card-header"><h3 class="card-title">Profil</h3></div>
        <div class="card-body text-center">
          <img src="<?php echo e($fotoSrc); ?>" alt="Foto Profil" class="rounded-circle" style="width:128px;height:128px;object-fit:cover;border:4px solid #008000">
          <h4 class="mt-3 mb-1"><?php echo e($namaTampil); ?></h4>
          <p class="text-body-secondary mb-2">@<?php echo e($username); ?></p>
          <p class="text-body-secondary mb-4"><?php echo nl2br(e($profil['bio'] ?? 'Belum ada bio.')); ?></p>
          <a href="?edit=1" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit Profil</a>
        </div>
      </div>
    <?php else: ?>
      <div class="card">
        <div class="card-header"><h3 class="card-title">Edit Profil</h3></div>
        <form action="profil.php" method="post" enctype="multipart/form-data">
          <?php echo csrf_input(); ?>
          <div class="card-body">
            <div class="d-flex align-items-center gap-4 mb-4">
              <img id="previewFoto" src="<?php echo e($fotoSrc); ?>" alt="Preview Foto" class="rounded-circle" style="width:96px;height:96px;object-fit:cover;border:3px solid #008000">
              <div>
                <h5 class="mb-1"><?php echo e($namaTampil); ?></h5>
                <p class="text-body-secondary mb-2">@<?php echo e($username); ?></p>
                <label class="btn btn-primary btn-sm mb-0">
                  <i class="bi bi-camera"></i> Ganti Foto
                  <input type="file" id="fotoInput" name="foto" accept=".jpg,.jpeg,.png,.svg" class="d-none">
                </label>
                <?php if (!empty($profil['foto'])): ?>
                  <a href="?hapusfoto=1" class="btn btn-danger btn-sm mb-0" onclick="return confirm('Hapus foto profil?')">Hapus Foto</a>
                <?php endif; ?>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($profil['nama'] ?? ''); ?>" required>
              </div>
              <div class="col-md-6">
                <label for="user" class="form-label">Username</label>
                <input type="text" class="form-control" id="user" value="<?php echo e($username); ?>" readonly>
              </div>
              <div class="col-md-6">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" value="<?php echo e($profil['nim'] ?? ''); ?>" required>
              </div>
              <div class="col-12">
                <label for="bio" class="form-label">Bio</label>
                <textarea class="form-control" id="bio" name="bio" rows="4" required><?php echo e($profil['bio'] ?? ''); ?></textarea>
              </div>
            </div>
          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
            <a href="profil.php" class="btn btn-default">Batal</a>
          </div>
        </form>
      </div>
      <script>
        document.getElementById('fotoInput').addEventListener('change', function (e) {
          const file = e.target.files[0];
          if (!file) return;
          const reader = new FileReader();
          reader.onload = function (ev) { document.getElementById('previewFoto').src = ev.target.result; };
          reader.readAsDataURL(file);
        });
      </script>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>
