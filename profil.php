<?php
session_start();
error_reporting(0);

if (empty($_SESSION['admin']) && empty($_SESSION['kader'])) {
  header("location: ./login.php");
  exit;
}

$uid = $_SESSION['user_id'] ?? 0;
$pesan = '';
$profil = [];
$db = null;

try {
  require_once 'config.php';
  $db = new Database();
} catch (Throwable $e) {
  $db = null;
}

if ($db !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = [
    'user_id' => $uid,
    'nama'    => $_POST['nama'] ?? '',
    'nim'     => $_POST['nim'] ?? '',
    'alamat'  => $_POST['alamat'] ?? '',
    'foto'    => $_POST['foto'] ?? '',
  ];
  try {
    if ($db->countWhere('profil', ['user_id' => $uid]) > 0) {
      $db->save('profil', $data, ['user_id' => $uid]);
    } else {
      $db->insert('profil', $data);
    }
    $pesan = 'Profil berhasil disimpan.';
  } catch (Throwable $e) {
    $pesan = 'Gagal menyimpan: tabel profil belum tersedia. Import file database.sql dulu.';
  }
}

if ($db !== null) {
  try {
    $row = $db->get('profil', ['user_id' => $uid]);
    if ($row) $profil = $row;
  } catch (Throwable $e) {
    $profil = [];
  }
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>HMI Komisariat Dakwah &amp; Saintek | Profil</title>
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;
        if (root.getAttribute('data-lte-color-mode') === 'off') return;
        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try { stored = localStorage.getItem(STORAGE_KEY); } catch {}
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') resolved = stored;
        else if (authored === 'dark' || authored === 'light') resolved = authored;
        else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) resolved = 'dark';
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) root.setAttribute('data-lte-theme-resolved', '');
      })();
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <link rel="preload" href="./assets/css/adminlte.css" as="style" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
  </head>

  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="index.php" class="nav-link">Beranda</a></li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
          </ul>
        </div>
      </nav>

      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="index.php" class="brand-link">
            <i class="bi bi-mortarboard-fill brand-image"></i>
            <span class="brand-text fw-light">HMI &middot; Profil</span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
              <li class="nav-item">
                <a href="index.php" class="nav-link"><i class="nav-icon bi bi-house-door"></i><p>Home</p></a>
              </li>
              <li class="nav-item">
                <a href="tentang.php" class="nav-link"><i class="nav-icon bi bi-info-circle"></i><p>Tentang HMI</p></a>
              </li>
              <li class="nav-item">
                <a href="struktur.php" class="nav-link"><i class="nav-icon bi bi-diagram-3"></i><p>Struktur</p></a>
              </li>
              <li class="nav-item">
                <a href="artikel-jurnal.php" class="nav-link"><i class="nav-icon bi bi-book"></i><p>Artikel / Jurnal</p></a>
              </li>
              <li class="nav-item">
                <a href="agenda.php" class="nav-link"><i class="nav-icon bi bi-calendar-event"></i><p>Agenda</p></a>
              </li>
              <li class="nav-header">AKUN</li>
              <li class="nav-item">
                <a href="profil.php" class="nav-link active"><i class="nav-icon bi bi-person"></i><p>Tambah Profil</p></a>
              </li>
              <?php if (!empty($_SESSION['admin'])): ?>
                <li class="nav-item">
                  <a href="admin/index.php" class="nav-link"><i class="nav-icon bi bi-speedometer2"></i><p>Dashboard Admin</p></a>
                </li>
                <li class="nav-item">
                  <a href="admin/kelola-kader.php" class="nav-link"><i class="nav-icon bi bi-people"></i><p>Kelola Kader</p></a>
                </li>
              <?php elseif (!empty($_SESSION['kader'])): ?>
                <li class="nav-item">
                  <a href="kader/index.php" class="nav-link"><i class="nav-icon bi bi-speedometer2"></i><p>Dashboard Kader</p></a>
                </li>
              <?php endif; ?>
              <li class="nav-item">
                <a href="logout.php" class="nav-link"><i class="nav-icon bi bi-box-arrow-right"></i><p>Keluar</p></a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>

      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6"><h1 class="mb-0 fs-3">Tambah / Ubah Profil</h1></div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-8">
                <?php if ($pesan !== ''): ?>
                  <div class="alert alert-info"><?php echo e($pesan); ?></div>
                <?php endif; ?>

                <div class="card">
                  <div class="card-header"><h3 class="card-title">Data Profil</h3></div>
                  <form action="profil.php" method="post">
                    <div class="card-body">
                      <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($profil['nama'] ?? ''); ?>" required>
                      </div>
                      <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" value="<?php echo e($profil['nim'] ?? ''); ?>">
                      </div>
                      <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo e($profil['alamat'] ?? ''); ?></textarea>
                      </div>
                      <div class="mb-3">
                        <label for="foto" class="form-label">Foto (nama file / URL)</label>
                        <input type="text" class="form-control" id="foto" name="foto" value="<?php echo e($profil['foto'] ?? ''); ?>">
                      </div>
                    </div>
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                      <a href="index.php" class="btn btn-default">Batal</a>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>

      <footer class="app-footer">
        <strong>Copyright &copy; 2026 &mdash; HMI Komisariat Dakwah &amp; Saintek.</strong>
      </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="./assets/js/adminlte.js"></script>
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = { scrollbarTheme: 'os-theme-light', scrollbarAutoHide: 'leave', scrollbarClickScroll: true };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;
        if (sidebarWrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && !isMobile) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: { theme: Default.scrollbarTheme, autoHide: Default.scrollbarAutoHide, clickScroll: Default.scrollbarClickScroll },
          });
        }
      });
    </script>
  </body>
</html>
