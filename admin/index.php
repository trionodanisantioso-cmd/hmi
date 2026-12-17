<?php
session_start();
error_reporting(0);

if (empty($_SESSION['admin'])) {
  header("location: ../login.php");
  exit;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>HMI Komisariat Dakwah &amp; Saintek | Dashboard Admin</title>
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
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
  </head>

  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="../index.php" class="nav-link">Beranda</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="../profil.php" class="nav-link"><i class="bi bi-person-circle"></i> Profil</a></li>
            <li class="nav-item"><a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
          </ul>
        </div>
      </nav>

      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="index.php" class="brand-link">
            <i class="bi bi-mortarboard-fill brand-image"></i>
            <span class="brand-text fw-light">HMI &middot; Admin</span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
              <li class="nav-item">
                <a href="index.php" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="kelola-kader.php" class="nav-link">
                  <i class="nav-icon bi bi-people"></i><p>Kelola Kader</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="kelola-artikel.php" class="nav-link">
                  <i class="nav-icon bi bi-book"></i><p>Kelola Artikel</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="kelola-struktur.php" class="nav-link">
                  <i class="nav-icon bi bi-diagram-3"></i><p>Kelola Struktur</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="kelola-agenda.php" class="nav-link">
                    <i class="nav-icon bi bi-calendar-event"></i><p>kelola agenda</p>
                </a>
              </li>
              <li class="nav-header">HALAMAN PUBLIK</li>
              <li class="nav-item">
                <a href="../index.php" class="nav-link">
                  <i class="nav-icon bi bi-house-door"></i><p>Home</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../tentang.php" class="nav-link"><i class="nav-icon bi bi-info-circle"></i><p>Tentang HMI</p></a>
              </li>
              <li class="nav-item">
                <a href="../struktur.php" class="nav-link"><i class="nav-icon bi bi-diagram-3"></i><p>Struktur</p></a>
              </li>
              <li class="nav-item">
                <a href="../artikel-jurnal.php" class="nav-link"><i class="nav-icon bi bi-book"></i><p>Artikel / Jurnal</p></a>
              </li>
              <li class="nav-item">
                <a href="../agenda.php" class="nav-link"><i class="nav-icon bi bi-calendar-event"></i><p>Agenda</p></a>
              </li>
              <li class="nav-header">AKUN</li>
              <li class="nav-item">
                <a href="../profil.php" class="nav-link"><i class="nav-icon bi bi-person"></i><p>Tambah Profil</p></a>
              </li>
              <li class="nav-item">
                <a href="../logout.php" class="nav-link"><i class="nav-icon bi bi-box-arrow-right"></i><p>Keluar</p></a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>

      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6"><h1 class="mb-0 fs-3">Selamat Datang, Admin</h1></div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <div class="row g-3">
              <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                  <div class="card-body text-center">
                    <i class="bi bi-people fs-1 text-primary"></i>
                    <h5 class="card-title mt-3">Kelola Kader</h5>
                    <p class="card-text">Tambah, ubah, dan hapus data kader komisariat.</p>
                    <a href="kelola-kader.php" class="btn btn-primary btn-sm">Buka</a>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                  <div class="card-body text-center">
                    <i class="bi bi-person fs-1 text-success"></i>
                    <h5 class="card-title mt-3">Profil Saya</h5>
                    <p class="card-text">Lengkapi atau perbarui profil kamu.</p>
                    <a href="../profil.php" class="btn btn-success btn-sm">Buka</a>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                  <div class="card-body text-center">
                    <i class="bi bi-house-door fs-1 text-warning"></i>
                    <h5 class="card-title mt-3">Lihat Situs</h5>
                    <p class="card-text">Kembali ke halaman depan yang dapat dilihat publik.</p>
                    <a href="../index.php" class="btn btn-warning btn-sm">Buka</a>
                  </div>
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
    <script src="../assets/js/adminlte.js"></script>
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
