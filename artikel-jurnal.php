<?php
session_start();
error_reporting(0);

$isAdmin  = !empty($_SESSION['admin']);
$isKader  = !empty($_SESSION['kader']);
$isMember = $isAdmin || $isKader;
?>
<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>HMI Komisariat Dakwah & SAINTEK &amp; Saintek | Artikel / Jurnal</title>

    <!--begin::Theme Init-->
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
    <!--end::Theme Init-->

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <link rel="preload" href="./assets/css/adminlte.css" as="style" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
  </head>

  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="index.php" class="nav-link">Beranda</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <?php if ($isMember): ?>
              <li class="nav-item">
                <a href="profil.php" class="nav-link"><i class="bi bi-person-circle"></i> Profil</a>
              </li>
              <li class="nav-item">
                <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Keluar</a>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a href="login.php" class="nav-link"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </nav>
      <!--end::Header-->

      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="index.php" class="brand-link">
            <i class="bi bi-mortarboard-fill brand-image"></i>
            <span class="brand-text fw-light">HMI</span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
              <li class="nav-item">
                <a href="artikel-jurnal.php" class="nav-link active">
                  <i class="nav-icon bi bi-house-door"></i><p>Home</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="tentang.php" class="nav-link">
                  <i class="nav-icon bi bi-info-circle"></i><p>Tentang HMI</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="struktur.php" class="nav-link">
                  <i class="nav-icon bi bi-diagram-3"></i><p>Struktur</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="artikel-jurnal.php" class="nav-link">
                  <i class="nav-icon bi bi-book"></i><p>Artikel / Jurnal</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="agenda.php" class="nav-link">
                  <i class="nav-icon bi bi-calendar-event"></i><p>Agenda</p>
                </a>
              </li>

              <?php if ($isMember): ?>
                <li class="nav-header">ANGGOTA</li>
                <li class="nav-item">
                  <a href="profil.php" class="nav-link">
                    <i class="nav-icon bi bi-person"></i><p>Tambah Profil</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="logout.php" class="nav-link">
                    <i class="nav-icon bi bi-box-arrow-right"></i><p>Keluar</p>
                  </a>
                </li>
              <?php else: ?>
                <li class="nav-header">AKUN</li>
                <li class="nav-item">
                  <a href="login.php" class="nav-link">
                    <i class="nav-icon bi bi-box-arrow-in-right"></i><p>Masuk</p>
                  </a>
                </li>
              <?php endif; ?>

              <?php if ($isAdmin): ?>
                <li class="nav-header">ADMIN</li>
                <li class="nav-item">
                  <a href="admin/index.php" class="nav-link">
                    <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard Admin</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="admin/kader.php" class="nav-link">
                    <i class="nav-icon bi bi-people"></i><p>Kelola Kader</p>
                  </a>
                </li>
              <?php elseif ($isKader): ?>
                <li class="nav-header">KADER</li>
                <li class="nav-item">
                  <a href="kader/index.php" class="nav-link">
                    <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard Kader</p>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </nav>
        </div>
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
      <main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Artikel / Jurnal</h1></div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Artikel / Jurnal</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Artikel / Jurnal</h3></div>
            <div class="card-body">
              <p class="text-body-secondary">Kumpulan artikel dan jurnal karya anggota akan ditampilkan di sini. Gunakan CRUD yang sudah ada di config.php untuk mengelola data.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
      <!--end::App Main-->

      <!--begin::Footer-->
      <footer class="app-footer">
        <strong>Copyright &copy; 2026 &mdash; HMI Komisariat Dakwah &amp; Saintek.</strong>
      </footer>
      <!--end::Footer-->

    </div>

    <!--begin::Scripts-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="./assets/js/adminlte.js"></script>
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;
        if (sidebarWrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && !isMobile) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::Scripts-->
  </body>
</html>
