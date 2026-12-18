<?php
if (session_status() === PHP_SESSION_NONE) session_start();

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
$logDir = __DIR__ . '/../logs';
if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
ini_set('error_log', $logDir . '/error.log');

if (!defined('BASE')) define('BASE', '');

require_once __DIR__ . '/../config.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function is_admin() { return !empty($_SESSION['admin']); }
function is_kader() { return !empty($_SESSION['kader']); }
function is_login() { return is_admin() || is_kader(); }
function uid() { return $_SESSION['user_id'] ?? 0; }

function require_login() {
  if (!is_login()) { header('location: ' . BASE . 'login.php'); exit; }
}
function require_admin() {
  if (!is_admin()) { header('location: ' . BASE . 'login.php'); exit; }
}
function flash($pesan) { $_SESSION['flash'] = $pesan; }
function flash_get() {
  $p = $_SESSION['flash'] ?? '';
  unset($_SESSION['flash']);
  return $p;
}
function act($key) {
  return (($GLOBALS['active'] ?? '') === $key) ? ' active' : '';
}

function csrf_token() {
  if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf_token'];
}
function csrf_input() {
  return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function csrf_check() {
  if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') return true;
  $token = $_POST['csrf_token'] ?? '';
  return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/* ---------- Keamanan upload ---------- */
function ekstensi_berbahaya($ext)
{
  return in_array(strtolower($ext), [
    'php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'phar',
    'exe', 'sh', 'bat', 'cmd', 'cgi', 'pl', 'py', 'rb',
    'js', 'jsp', 'asp', 'aspx', 'htaccess', 'htpasswd'
  ], true);
}

/* ---------- Helper CRUD terpusat (memanggil method lama di config.php) ---------- */

function crud_dir($cfg) {
  return __DIR__ . '/../uploads/' . ($cfg['upload'] ?? $cfg['tabel']) . '/';
}

function crud_upload_foto($cfg, &$pesan) {
  if (empty($cfg['foto'])) return '';
  if (empty($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) return '';
  $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
  if ($ext === '') $ext = 'bin';
  if (ekstensi_berbahaya($ext)) { $pesan = 'Ekstensi file tidak diizinkan.'; return ''; }
  if ($_FILES['foto']['size'] > 10 * 1024 * 1024) {
    $pesan = 'Ukuran file maksimal 10 MB.';
    return '';
  }
  $dir = crud_dir($cfg);
  if (!is_dir($dir)) mkdir($dir, 0755, true);
  $nama = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
  move_uploaded_file($_FILES['foto']['tmp_name'], $dir . $nama);
  return $nama;
}

function crud_hapus_file($cfg, $foto) {
  if (empty($foto)) return;
  @unlink(crud_dir($cfg) . $foto);
}

/* ---------- Helper jurnal ---------- */

function jurnal_dir() { return __DIR__ . '/../uploads/jurnal/'; }

function jurnal_upload_file(&$pesan, $field = 'file') {
  if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return '';
  $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  if ($ext === '') $ext = 'bin';
  if (ekstensi_berbahaya($ext)) { $pesan = 'Ekstensi file tidak diizinkan.'; return ''; }
  if ($_FILES[$field]['size'] > 10 * 1024 * 1024) {
    $pesan = 'Ukuran file maksimal 10 MB.';
    return '';
  }
  $dir = jurnal_dir();
  if (!is_dir($dir)) mkdir($dir, 0755, true);
  $nama = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
  move_uploaded_file($_FILES[$field]['tmp_name'], $dir . $nama);
  return $nama;
}

function jurnal_hapus_file($foto) {
  if (empty($foto)) return;
  @unlink(jurnal_dir() . $foto);
}

function preview_file($file, $id, $prefix = '', $judul = 'File', $folder = 'jurnal', $thumbnail = false) {
  if (empty($file)) { echo '-'; return; }
  $src = $prefix . 'uploads/' . $folder . '/' . rawurlencode($file);
  $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
  $pid = 'panelFile' . md5($folder . '_' . $id);
  $adalahGambar = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);

  // Foto tampil di panel samping (tanpa backdrop)
  if ($adalahGambar) {
    $fid = 'panelFoto' . md5($folder . '_' . $id);
    if ($thumbnail) {
      echo '<img src="' . e($src) . '" alt="' . e($judul) . '" class="foto-bisa-diperbesar" style="width:48px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #008000" data-foto-panel="' . $fid . '">';
    } else {
      echo '<button type="button" class="btn btn-primary btn-sm" data-foto-panel="' . $fid . '">Lihat Foto</button>';
    }
    echo '<div class="preview-panel samping" id="' . $fid . '">';
    echo '<div class="preview-panel-header"><span class="fw-bold">' . e($judul) . '</span>';
    echo '<div class="d-flex align-items-center gap-2">';
    echo '<button type="button" class="btn btn-sm btn-light" data-tutup-foto>Tutup</button>';
    echo '<button type="button" class="btn-close" data-tutup-foto aria-label="Tutup"></button>';
    echo '</div></div>';
    echo '<div class="preview-panel-body text-center"><img src="' . e($src) . '" alt="' . e($judul) . '"></div>';
    echo '</div>';
    return;
  }

  // Dokumen tetap panel inline di bawah baris
  if ($thumbnail) {
    echo '<button type="button" class="btn btn-primary btn-sm" data-preview="' . $pid . '"><i class="bi bi-file-earmark"></i></button>';
  } else {
    echo '<button type="button" class="btn btn-primary btn-sm" data-preview="' . $pid . '">Lihat</button>';
  }

  echo '<div class="preview-panel" id="' . $pid . '">';
  echo '<div class="preview-panel-header"><span class="fw-bold">' . e($judul) . '</span>';
  echo '<div class="d-flex align-items-center gap-2">';
  echo '<button type="button" class="btn btn-sm btn-light" data-tutup-panel>Tutup</button>';
  echo '<button type="button" class="btn-close" data-tutup-panel aria-label="Tutup"></button>';
  echo '</div></div>';
  echo '<div class="preview-panel-body">';

  if ($ext === 'pdf' || in_array($ext, ['txt', 'md', 'csv', 'html', 'htm'])) {
    echo '<iframe src="' . e($src) . '"></iframe>';
  } elseif ($adalahGambar) {
    echo '<img src="' . e($src) . '" alt="' . e($judul) . '">';
  } elseif ($ext === 'docx') {
    echo '<div class="mammoth-docx" data-docx-src="' . e($src) . '"><p class="text-body-secondary">Memuat isi dokumen...</p></div>';
  } else {
    echo '<div class="text-center p-3"><i class="bi bi-file-earmark fs-1 text-primary"></i>';
    echo '<p class="text-body-secondary mb-3 mt-3">Pratinjau format ' . e(strtoupper($ext)) . ' tidak tersedia di browser.</p>';
    echo '<a href="' . e($src) . '" class="btn btn-primary btn-sm" target="_blank">Buka</a> ';
    echo '<a href="' . e($src) . '" class="btn btn-success btn-sm" download>Unduh</a>';
    echo '</div>';
  }
  echo '</div></div>';
}

function preview_jurnal($file, $id, $prefix = '', $judul = 'Jurnal') {
  preview_file($file, $id, $prefix, $judul, 'jurnal');
}

/* ---------- Konfigurasi form per entitas ---------- */

function form_config($key) {
  // Semua format file diterima, batas 10 MB
  $gambar = ['ext' => [], 'max' => 10 * 1024 * 1024];
  $pdf = ['ext' => [], 'max' => 10 * 1024 * 1024];

  $cfg = [
    'kader' => [
      'tabel' => 'kader', 'judul' => 'Kader', 'akun' => true,
      'upload' => 'kader', 'file' => 'foto',
      'ext' => $gambar['ext'], 'max' => $gambar['max'],
      'fields' => [['nama', 'Nama', 'text'], ['nim', 'NIM', 'text'], ['jabatan', 'Jabatan', 'text']],
      'kembali' => 'kelola-kader.php', 'tambah' => 'tambah-kader.php', 'edit' => 'edit-kader.php',
      'order' => 'id',
    ],
    'artikel' => [
      'tabel' => 'berita', 'judul' => 'Artikel', 'user' => true,
      'upload' => 'artikel', 'file' => 'gambar',
      'ext' => $gambar['ext'], 'max' => $gambar['max'],
      'fields' => [['judul', 'Judul', 'text'], ['isi', 'Isi Artikel', 'textarea']],
      'kembali' => 'kelola-artikel.php', 'tambah' => 'tambah-artikel.php', 'edit' => 'edit-artikel.php',
      'order' => 'tanggal DESC, id DESC',
    ],
    'agenda' => [
      'tabel' => 'agenda', 'judul' => 'Agenda',
      'upload' => 'agenda', 'file' => 'foto',
      'ext' => $gambar['ext'], 'max' => $gambar['max'],
      'fields' => [['judul', 'Judul', 'text'], ['tanggal', 'Tanggal', 'date'], ['lokasi', 'Lokasi', 'text'], ['keterangan', 'Keterangan', 'textarea']],
      'kembali' => 'kelola-agenda.php', 'tambah' => 'tambah-agenda.php', 'edit' => 'edit-agenda.php',
      'order' => 'tanggal, id',
    ],
    'struktur' => [
      'tabel' => 'struktur', 'judul' => 'Struktur',
      'upload' => 'struktur', 'file' => 'foto',
      'ext' => $gambar['ext'], 'max' => $gambar['max'],
      'fields' => [['jabatan', 'Jabatan', 'text'], ['nama', 'Nama', 'text'], ['urutan', 'Urutan', 'number'], ['biografi', 'Biografi', 'textarea']],
      'kembali' => 'kelola-struktur.php', 'tambah' => 'tambah-struktur.php', 'edit' => 'edit-struktur.php',
      'order' => 'urutan, id',
    ],
    'jurnal' => [
      'tabel' => 'jurnal', 'judul' => 'Jurnal', 'user' => true, 'status' => 'diterbitkan',
      'upload' => 'jurnal', 'file' => 'file',
      'ext' => [], 'max' => 10 * 1024 * 1024,
      'fields' => [['judul', 'Judul', 'text'], ['deskripsi', 'Deskripsi', 'textarea']],
      'kembali' => 'kelola-jurnal.php', 'tambah' => 'tambah-jurnal.php', 'edit' => 'edit-jurnal.php',
      'order' => 'tanggal DESC, id DESC',
    ],
    'tentang' => [
      'tabel' => 'tentang', 'judul' => 'Tentang HMI',
      'fields' => [['judul', 'Judul', 'text'], ['isi', 'Isi', 'textarea']],
      'kembali' => '../tentang.php',
    ],
    'artikel-kader' => [
      'tabel' => 'berita', 'judul' => 'Artikel', 'user' => true,
      'upload' => 'artikel', 'file' => 'gambar',
      'ext' => $gambar['ext'], 'max' => $gambar['max'],
      'fields' => [['judul', 'Judul', 'text'], ['isi', 'Isi Artikel', 'textarea']],
      'kembali' => 'artikel-saya.php', 'tambah' => 'tambah-artikel.php', 'edit' => 'edit-artikel.php',
    ],
  ];
  return $cfg[$key];
}

/* ---------- Helper form tambah/edit terpisah ---------- */

function form_upload_file($cfg, &$pesan) {
  $field = $cfg['file'] ?? '';
  if ($field === '' || empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return '';
  $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  if ($ext === '') $ext = 'bin';
  if (ekstensi_berbahaya($ext)) { $pesan = 'Ekstensi file tidak diizinkan.'; return ''; }
  if ($_FILES[$field]['size'] > ($cfg['max'] ?? 3 * 1024 * 1024)) {
    $pesan = 'Ukuran file terlalu besar.';
    return '';
  }
  $dir = __DIR__ . '/../uploads/' . ($cfg['upload'] ?? 'umum') . '/';
  if (!is_dir($dir)) mkdir($dir, 0755, true);
  $nama = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
  move_uploaded_file($_FILES[$field]['tmp_name'], $dir . $nama);
  return $nama;
}

function form_hapus_file($cfg, $nama) {
  if ($nama === '') return;
  @unlink(__DIR__ . '/../uploads/' . ($cfg['upload'] ?? 'umum') . '/' . $nama);
}

function form_simpan($db, $cfg) {
  if (!csrf_check()) return 'Token tidak valid. Silakan muat ulang halaman.';
  $tabel = $cfg['tabel'];
  $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
  $lama = $id ? $db->get($tabel, ['id' => $id]) : null;
  if ($id && !$lama) return 'Data tidak ditemukan.';

  $data = [];
  foreach ($cfg['fields'] as $f) {
    $v = trim($_POST[$f[0]] ?? '');
    if ($v === '') return $f[1] . ' wajib diisi.';
    $data[$f[0]] = $v;
  }

  $pesan = '';
  if (!empty($cfg['file'])) {
    $field = $cfg['file'];
    $baru = form_upload_file($cfg, $pesan);
    if ($pesan !== '') return $pesan;
    if ($baru !== '') {
      if ($lama && !empty($lama[$field])) form_hapus_file($cfg, $lama[$field]);
      $data[$field] = $baru;
    } elseif (!$id) {
      return 'File wajib diunggah saat menambah.';
    }
  }

  if (!empty($cfg['akun'])) {
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';
    if ($user === '') return 'Username wajib diisi.';
    if (!$id && $pass === '') return 'Password wajib diisi.';
    $cek = $db->get('users', ['user' => $user]);
    if ($cek && (int)$cek['id'] !== (int)($lama['user_id'] ?? 0)) return 'Username sudah dipakai akun lain.';
    if ($lama && !empty($lama['user_id'])) {
      $u = ['user' => $user, 'role' => 'kader'];
      if ($pass !== '') $u['pass'] = password_hash($pass, PASSWORD_DEFAULT);
      $db->save('users', $u, ['id' => $lama['user_id']]);
    } else {
      $db->insert('users', ['user' => $user, 'pass' => password_hash($pass, PASSWORD_DEFAULT), 'role' => 'kader']);
      $u = $db->get('users', ['user' => $user]);
      $data['user_id'] = $u['id'];
    }
  }

  if (!$id && !empty($cfg['user'])) $data['user_id'] = uid();
  if (!$id && !empty($cfg['status'])) $data['status'] = $cfg['status'];

  if ($id) { $db->save($tabel, $data, ['id' => $id]); flash('Data diubah.'); }
  else { $db->insert($tabel, $data); flash('Data ditambah.'); }
  header('location: ' . $cfg['kembali']); exit;
}

function form_tampil($cfg, $edit, $pesan, $action, $akun = null) {
  if ($pesan !== '') echo '<div class="alert alert-info">' . e($pesan) . '</div>';
  echo '<div class="card"><div class="card-header"><h3 class="card-title">' . ($edit ? 'Ubah ' : 'Tambah ') . e($cfg['judul']) . '</h3></div>';
  echo '<form action="' . e($action) . '" method="post"' . (!empty($cfg['file']) ? ' enctype="multipart/form-data"' : '') . '>';
  if ($edit) echo '<input type="hidden" name="id" value="' . (int)$edit['id'] . '">';
  echo csrf_input();
  echo '<div class="card-body">';
  if (!empty($cfg['akun'])) {
    $user = $akun['user'] ?? '';
    echo '<div class="mb-3"><label class="form-label">Username</label><input type="text" class="form-control" name="user" value="' . e($user) . '" required></div>';
    echo '<div class="mb-3"><label class="form-label">Password ' . ($edit ? '(kosongkan jika tidak diubah)' : '') . '</label><input type="password" class="form-control" name="pass"' . ($edit ? '' : ' required') . '></div>';
  }
  foreach ($cfg['fields'] as $f) {
    echo '<div class="mb-3"><label class="form-label" for="' . $f[0] . '">' . e($f[1]) . '</label>';
    if ($f[2] === 'textarea') echo '<textarea class="form-control" id="' . $f[0] . '" name="' . $f[0] . '" rows="4" required>' . e($edit[$f[0]] ?? '') . '</textarea>';
    else echo '<input type="' . $f[2] . '" class="form-control" id="' . $f[0] . '" name="' . $f[0] . '" value="' . e($edit[$f[0]] ?? '') . '" required>';
    echo '</div>';
  }
  if (!empty($cfg['file'])) {
    $field = $cfg['file'];
    echo '<div class="mb-3"><label class="form-label" for="' . $field . '">File ' . e($cfg['judul']) . '</label>';
    echo '<input type="file" class="form-control" id="' . $field . '" name="' . $field . '"' . ($edit ? '' : ' required') . '>';
    if ($edit && !empty($edit[$field])) echo '<small class="text-body-secondary">File saat ini: ' . e($edit[$field]) . ' (kosongkan jika tidak diganti)</small>';
    echo '</div>';
  }
  echo '</div><div class="card-footer"><button type="submit" class="btn btn-primary">Simpan</button> <a href="' . e($cfg['kembali']) . '" class="btn btn-default">Batal</a></div></form></div>';
}

function crud_list($db, $cfg) {
  $r = crud_handle($db, $cfg);
  $judul = $cfg['judul'];
  echo '<div class="card"><div class="card-header"><h3 class="card-title">Daftar ' . e($judul) . '</h3>';
  if (!empty($cfg['tambah'])) echo '<div class="card-tools"><a href="' . e($cfg['tambah']) . '" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah ' . e($judul) . '</a></div>';
  echo '</div><div class="card-body p-0">';
  if (count($r['rows']) === 0) {
    echo '<p class="p-3 text-body-secondary mb-0">Belum ada data.</p>';
  } else {
    $tampil = array_slice(array_filter($cfg['fields'] ?? [], function ($f) { return $f[2] !== 'textarea'; }), 0, 3);
    echo '<div class="table-responsive"><table class="table table-hover mb-0"><thead><tr>';
    foreach ($tampil as $f) echo '<th>' . e($f[1]) . '</th>';
    if (!empty($cfg['akun'])) echo '<th>Username</th>';
    if (!empty($cfg['preview'])) echo '<th>File</th>';
    echo '<th>Aksi</th></tr></thead><tbody>';
    foreach ($r['rows'] as $row) {
      echo '<tr>';
      foreach ($tampil as $f) echo '<td>' . e($row[$f[0]] ?? '-') . '</td>';
      if (!empty($cfg['akun'])) echo '<td>' . e($row['username'] ?? '-') . '</td>';
      if (!empty($cfg['preview'])) {
        echo '<td>';
        preview_jurnal($row['file'] ?? '', (int)$row['id'], '../', $row['judul']);
        echo '</td>';
      }
      echo '<td>';
      if (!empty($cfg['edit'])) echo '<a href="' . e($cfg['edit']) . '?id=' . (int)$row['id'] . '" class="btn btn-primary btn-sm">Ubah</a> ';
      echo '<a href="?hapus=' . (int)$row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Hapus data ini?\')">Hapus</a>';
      echo '</td></tr>';
    }
    echo '</tbody></table></div>';
  }
  echo '</div></div>';
}

function crud_handle($db, $cfg) {
  $tabel = $cfg['tabel'];
  $fields = $cfg['fields'] ?? [];
  $self = basename($_SERVER['PHP_SELF']);
  $edit = null;
  $pesan = '';

  if (isset($_GET['hapusfoto'])) {
    $id = (int)$_GET['hapusfoto'];
    $old = $db->get($tabel, ['id' => $id]);
    if ($old && !empty($old['foto'])) {
      crud_hapus_file($cfg, $old['foto']);
      $db->save($tabel, ['foto' => ''], ['id' => $id]);
      flash('Foto dihapus.');
    }
    header('location: ' . $self); exit;
  }

  if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $old = $db->get($tabel, ['id' => $id]);
    if ($old) {
      if (!empty($cfg['akun']) && !empty($old['user_id'])) $db->del('users', ['id' => $old['user_id']]);
      if ($tabel === 'jurnal') jurnal_hapus_file($old['file'] ?? '');
      else {
        $kolomFile = ($tabel === 'berita') ? 'gambar' : 'foto';
        crud_hapus_file($cfg, $old[$kolomFile] ?? '');
      }
      $db->del($tabel, ['id' => $id]);
      flash(!empty($cfg['akun']) ? 'Data dan akun dihapus.' : 'Data dihapus.');
    }
    header('location: ' . $self); exit;
  }


  if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($cfg['moderasi'])) {
    $data = [];
    foreach ($fields as $f) {
      $v = $_POST[$f[0]] ?? '';
      $data[$f[0]] = ($f[2] === 'date' && $v === '') ? null : $v;
    }

    $idEdit = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
    $uidLama = 0;
    if ($idEdit) {
      $lama = $db->get($tabel, ['id' => $idEdit]);
      $uidLama = (int)($lama['user_id'] ?? 0);
    }

    $fotoBaru = crud_upload_foto($cfg, $pesan);
    if ($fotoBaru !== '') $data['foto'] = $fotoBaru;

    if ($pesan === '') {
      if (!empty($cfg['akun'])) {
        $username = trim($_POST['user'] ?? '');
        $password = $_POST['pass'] ?? '';
        if ($username === '') {
          $pesan = 'Username wajib diisi.';
        } elseif (!$idEdit && $password === '') {
          $pesan = 'Password wajib diisi untuk akun baru.';
        } else {
          $cek = $db->get('users', ['user' => $username]);
          if ($cek && (int)$cek['id'] !== $uidLama) {
            $pesan = 'Username sudah dipakai akun lain.';
          } else {
            if ($uidLama) {
              $udata = ['user' => $username, 'role' => 'kader'];
              if ($password !== '') $udata['pass'] = password_hash($password, PASSWORD_DEFAULT);
              $db->save('users', $udata, ['id' => $uidLama]);
            } else {
              $db->insert('users', ['user' => $username, 'pass' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'kader']);
              $u = $db->get('users', ['user' => $username]);
              $data['user_id'] = $u['id'];
            }
          }
        }
      }

      if ($pesan === '') {
        if ($idEdit) {
          $ok = $db->save($tabel, $data, ['id' => $idEdit]);
          flash($ok ? 'Data diubah.' : 'Gagal menyimpan.');
        } else {
          $ok = $db->insert($tabel, $data);
          flash($ok ? 'Data ditambah.' : 'Gagal menyimpan.');
        }
        header('location: ' . $self); exit;
      }
    }
  }

  if (isset($_GET['edit'])) $edit = $db->get($tabel, ['id' => (int)$_GET['edit']]);

  if (!empty($cfg['akun'])) {
    $rows = $db->sql("SELECT k.*, u.user AS username FROM $tabel k LEFT JOIN users u ON k.user_id = u.id ORDER BY k.id");
  } elseif (!empty($cfg['order'])) {
    $rows = $db->sql('SELECT * FROM ' . $tabel . ' ORDER BY ' . $cfg['order']);
  } else {
    $rows = $db->show($tabel);
  }

  $akun = (!empty($cfg['akun']) && $edit && !empty($edit['user_id'])) ? $db->get('users', ['id' => $edit['user_id']]) : null;
  return ['edit' => $edit, 'rows' => $rows, 'pesan' => $pesan, 'akun' => $akun];
}

function crud_page($db, $cfg, $r = null) {
  if ($r === null) $r = crud_handle($db, $cfg);
  $self = basename($_SERVER['PHP_SELF']);
  $judul = $cfg['judul'] ?? 'Data';
  $fields = $cfg['fields'] ?? [];

  if (!empty($cfg['deskripsi'])) echo '<p class="text-body-secondary">' . e($cfg['deskripsi']) . '</p>';
  if ($r['pesan'] !== '') echo '<div class="alert alert-info">' . e($r['pesan']) . '</div>';

  if (!empty($cfg['moderasi'])) {
    echo '<div class="card"><div class="card-header"><h3 class="card-title">Daftar ' . e($judul) . '</h3></div><div class="card-body p-0">';
    if (count($r['rows']) === 0) {
      echo '<p class="p-3 text-body-secondary mb-0">Belum ada data.</p>';
    } else {
      echo '<div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Judul</th><th>Status</th><th>File</th><th>Aksi</th></tr></thead><tbody>';
      foreach ($r['rows'] as $row) {
        echo '<tr><td><strong>' . e($row['judul']) . '</strong><br><small class="text-body-secondary">' . e($row['deskripsi'] ?? '') . '</small></td>';
        echo '<td>' . e($row['status']) . '</td><td>';
        preview_jurnal($row['file'] ?? '', (int)$row['id'], '../', $row['judul']);
        echo '</td><td>';
        echo '<a href="?hapus=' . (int)$row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Hapus jurnal ini?\')">Hapus</a>';
        echo '</td></tr>';
      }
      echo '</tbody></table></div>';
    }
    echo '</div></div>';
    return;
  }

  $tampil = array_slice(array_filter($fields, function ($f) { return $f[2] !== 'textarea'; }), 0, 3);

  echo '<div class="row g-3"><div class="col-lg-7"><div class="card"><div class="card-header"><h3 class="card-title">Daftar ' . e($judul) . '</h3></div><div class="card-body p-0">';
  if (count($r['rows']) === 0) {
    echo '<p class="p-3 text-body-secondary mb-0">Belum ada data.</p>';
  } else {
    echo '<div class="table-responsive"><table class="table table-hover mb-0"><thead><tr>';
    foreach ($tampil as $f) echo '<th>' . e($f[1]) . '</th>';
    if (!empty($cfg['akun'])) echo '<th>Username</th>';
    if (!empty($cfg['foto'])) echo '<th>Foto</th>';
    echo '<th>Aksi</th></tr></thead><tbody>';
    foreach ($r['rows'] as $row) {
      echo '<tr>';
      foreach ($tampil as $f) echo '<td>' . e($row[$f[0]] ?? '-') . '</td>';
      if (!empty($cfg['akun'])) echo '<td>' . e($row['username'] ?? '-') . '</td>';
      if (!empty($cfg['foto'])) {
        echo '<td>';
        if (!empty($row['foto'])) {
          echo '<img src="../uploads/' . e($cfg['upload'] ?? $cfg['tabel']) . '/' . e(rawurlencode($row['foto'])) . '" alt="Foto" style="width:48px;height:48px;object-fit:cover;border-radius:6px"> ';
          echo '<a href="?hapusfoto=' . (int)$row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Hapus foto?\')">Hapus Foto</a>';
        } else echo '-';
        echo '</td>';
      }
      echo '<td><a href="?edit=' . (int)$row['id'] . '" class="btn btn-primary btn-sm">Ubah</a> ';
      echo '<a href="?hapus=' . (int)$row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Hapus data ini?\')">Hapus</a></td></tr>';
    }
    echo '</tbody></table></div>';
  }
  echo '</div></div></div>';

  echo '<div class="col-lg-5"><div class="card"><div class="card-header"><h3 class="card-title">' . ($r['edit'] ? 'Ubah ' : 'Tambah ') . e($judul) . '</h3></div>';
  echo '<form action="' . e($self) . '" method="post"' . (!empty($cfg['foto']) ? ' enctype="multipart/form-data"' : '') . '>';
  if ($r['edit']) echo '<input type="hidden" name="id" value="' . (int)$r['edit']['id'] . '">';
  echo '<div class="card-body">';
  if (!empty($cfg['akun'])) {
    echo '<div class="mb-3"><label class="form-label">Username (untuk login)</label><input type="text" class="form-control" name="user" value="' . e($r['akun']['user'] ?? '') . '" required></div>';
    echo '<div class="mb-3"><label class="form-label">Password ' . ($r['edit'] ? '(kosongkan jika tidak diubah)' : '') . '</label><input type="password" class="form-control" name="pass"' . ($r['edit'] ? '' : ' required') . '></div>';
  }
  foreach ($fields as $f) {
    echo '<div class="mb-3"><label class="form-label" for="' . $f[0] . '">' . e($f[1]) . '</label>';
    if ($f[2] === 'textarea') {
      echo '<textarea class="form-control" id="' . $f[0] . '" name="' . $f[0] . '" rows="3">' . e($r['edit'][$f[0]] ?? '') . '</textarea>';
    } else {
      echo '<input type="' . $f[2] . '" class="form-control" id="' . $f[0] . '" name="' . $f[0] . '" value="' . e($r['edit'][$f[0]] ?? '') . '">';
    }
    echo '</div>';
  }
  if (!empty($cfg['foto'])) {
    echo '<div class="mb-3"><label class="form-label" for="foto">File (semua format, maks. 10 MB)</label><input type="file" class="form-control" id="foto" name="foto">';
    if ($r['edit'] && !empty($r['edit']['foto'])) echo '<small class="text-body-secondary">Foto saat ini: ' . e($r['edit']['foto']) . '</small>';
    echo '</div>';
  }
  echo '</div><div class="card-footer"><button type="submit" class="btn btn-primary">Simpan</button> <a href="' . e($self) . '" class="btn btn-default">Reset</a></div></form></div></div></div>';
}
