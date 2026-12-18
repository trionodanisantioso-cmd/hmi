<?php
$title = $title ?? 'HMI Komisariat Dakwah & Saintek';
$active = $active ?? '';
$fotoAvatar = '';
if (is_login()) {
  try {
    $dbAvatar = new Database();
    $p = $dbAvatar->get('profil', ['user_id' => uid()]);
    if ($p && !empty($p['foto'])) $fotoAvatar = $p['foto'];
  } catch (Throwable $e) {
  }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>HMI Komisariat Dakwah &amp; Saintek | <?php echo e($title); ?></title>
    <link rel="icon" href="<?php echo BASE; ?>assets/img/dakwah.svg" type="image/svg+xml" />
    <script>
      try { localStorage.removeItem('lte-theme'); } catch {}
      document.documentElement.setAttribute('data-bs-theme', 'light');
      document.documentElement.style.colorScheme = 'light';
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <link rel="preload" href="<?php echo BASE; ?>assets/css/adminlte.css" as="style" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="<?php echo BASE; ?>assets/css/adminlte.css" />
    <style>
      html, body, .app-wrapper { overflow-x: hidden; }
      /* Sidebar tetap diam saat halaman digulir */
      @media (min-width: 992px) {
        .app-sidebar {
          position: fixed !important;
          top: 0; left: 0; bottom: 0;
          width: 250px; height: 100vh;
          overflow-y: auto; z-index: 1030;
        }
        .app-wrapper { padding-left: 250px; }
      }
      body.sidebar-collapse .app-wrapper { padding-left: 0 !important; }
      body.sidebar-collapse .app-sidebar { margin-left: -250px !important; }
      .app-wrapper { transition: none; }
      body.bg-hmi { background: linear-gradient(135deg, #ffffff 0%, #008000 100%) !important; }
      .app-content-header,
      .app-footer { background: rgba(255, 255, 255, 0.92); border-radius: 0.5rem; padding: 0.75rem 1rem; }
      .app-sidebar,
      .app-sidebar.bg-body-secondary { background: #008000 !important; color: #ffffff !important; }
      .app-sidebar .brand-link,
      .app-sidebar .brand-text,
      .app-sidebar .nav-header,
      .app-sidebar .nav-link,
      .app-sidebar .nav-link p { color: #ffffff !important; }
      .app-sidebar .nav-link.active { background: #ffffff !important; }
      .app-sidebar .nav-link.active,
      .app-sidebar .nav-link.active p { color: #008000 !important; }
      .app-sidebar .brand-image { width: 32px; height: 48px; object-fit: contain; margin: 0 0.5rem 0 0; opacity: 1; }
      .app-header { background: #ffffff !important; }
      .app-main { color: #000000 !important; }
      .card,
      .card-header,
      .card-footer { background: #ffffff !important; color: #000000 !important; }
      .card .text-body-secondary { color: #333333 !important; }
      .btn-primary,
      .btn-success,
      .btn-warning,
      .btn-danger { background: #008000 !important; border-color: #008000 !important; color: #ffffff !important; }
      .text-primary,
      .text-success,
      .text-warning,
      .text-danger { color: #008000 !important; }
      .foto-avatar { width: 30px; height: 30px; object-fit: cover; border-radius: 50%; margin-right: 0.35rem; }
      /* Animasi klik & hover */
      .btn,
      .nav-link,
      .brand-link,
      .card,
      img.foto-bisa-diperbesar { transition: transform .16s ease, box-shadow .16s ease, opacity .16s ease, background-color .16s ease; }
      .btn:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0, 128, 0, .25); }
      .btn:active { transform: scale(.95); }
      .nav-link:hover { transform: translateX(4px); opacity: .9; }
      .nav-link:active { transform: scale(.97); }
      .brand-link:hover { transform: scale(1.03); }
      .card:hover { transform: translateY(-3px); box-shadow: 0 8px 18px rgba(0, 128, 0, .15); }
      img.foto-bisa-diperbesar { cursor: zoom-in; }
      img.foto-bisa-diperbesar:hover { transform: scale(1.04); box-shadow: 0 4px 12px rgba(0, 0, 0, .2); }
      @keyframes hmiFadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
      .app-content > .container-fluid > * { animation: hmiFadeIn .28s ease both; }
      /* Pratinjau dokumen hasil konversi */
      body.modal-open { padding-right: 0 !important; }
      .modal-body { background: #ffffff; }
      .docx-preview {
        background: #ffffff;
        color: #000000;
        font-family: "Source Sans 3", Arial, Helvetica, sans-serif;
        font-size: 14px;
        line-height: 1.6;
        max-width: 820px;
        margin: 0 auto;
        padding: 1rem 1.25rem;
        overflow-wrap: anywhere;
      }
      .docx-preview h1, .docx-preview h2, .docx-preview h3, .docx-preview h4 { font-size: 1.15rem; margin: 1rem 0 .5rem; }
      .docx-preview p { margin: 0 0 .75rem; }
      .docx-preview img { max-width: 100%; height: auto; display: block; margin: .5rem auto; }
      .docx-preview table { width: 100%; border-collapse: collapse; margin: .5rem 0; }
      .docx-preview td, .docx-preview th { border: 1px solid #dddddd; padding: .35rem .5rem; }
      .modal-header .btn-close { margin-left: .25rem; }
      /* Panel pratinjau tanpa backdrop */
      .preview-panel {
        position: fixed; top: 0; right: 0; width: 480px; max-width: 100vw;
        height: 100vh; background: #ffffff; z-index: 1055;
        transform: translateX(100%); transition: transform .25s ease;
        box-shadow: -6px 0 24px rgba(0, 0, 0, .18);
        display: flex; flex-direction: column;
      }
      .preview-panel.open { transform: translateX(0); }
      .preview-panel-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: .75rem 1rem; background: #008000; color: #ffffff;
      }
      .preview-panel-header .btn-close { filter: invert(1); }
      .preview-panel-header .btn-light { background: #ffffff; color: #008000; border-color: #ffffff; }
      .preview-panel-body { flex: 1; overflow: auto; padding: 1rem; background: #ffffff; }
      .preview-panel-body iframe { width: 100%; height: 70vh; border: 0; }
      .preview-panel-body img { max-width: 100%; height: auto; display: block; }
      /* Panel menjadi bagian halaman (tidak menimpa konten) */
      .preview-panel.inline {
        position: static; width: 100%; height: auto; max-height: none;
        transform: none; box-shadow: none; border: 1px solid #dddddd;
        border-radius: .5rem; margin-top: 1rem; display: none;
      }
      .preview-panel.inline.open { display: flex; }
      .preview-panel.inline .preview-panel-body { max-height: 60vh; }
      .preview-row > td { padding: 0 !important; }
      .preview-row .preview-panel { margin: 0; border-radius: 0 0 .5rem .5rem; }
      /* Panel foto mengambang di pinggir kanan, tanpa backdrop */
      .preview-panel.samping {
        position: fixed; top: 0; right: 0; left: auto;
        width: 480px; max-width: 100vw; height: 100vh;
        display: none; z-index: 1060;
      }
      .preview-panel.samping.open { display: flex; }
      /* Kerapian tabel & kartu */
      .table-responsive { max-width: 100%; scrollbar-width: thin; }
      .table-responsive > table { width: 100%; }
      .table td { word-break: break-word; }
      .card-body.d-flex.flex-column { min-height: 210px; }
      .card-body.d-flex.flex-column > .btn,
      .card-body.d-flex.flex-column > a.btn { margin-top: auto; }
      .app-footer { font-size: .9rem; }
    </style>
  </head>

  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-hmi">
    <div class="app-wrapper">

      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="<?php echo BASE; ?>index.php" class="nav-link">Beranda</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item d-none d-md-block">
              <form action="<?php echo BASE; ?>cari.php" method="get" class="d-flex" role="search">
                <input type="search" name="q" class="form-control form-control-sm" placeholder="Cari artikel, jurnal, agenda, struktur..." style="width:230px">
                <button type="submit" class="btn btn-primary btn-sm ms-1"><i class="bi bi-search"></i></button>
              </form>
            </li>
            <?php if (is_login()): ?>
              <li class="nav-item">
                <a href="<?php echo BASE; ?>profil.php" class="nav-link">
                  <?php if ($fotoAvatar !== ''): ?>
                    <img src="<?php echo BASE; ?>uploads/profil/<?php echo e(rawurlencode($fotoAvatar)); ?>" alt="Foto Profil" class="foto-avatar">
                  <?php else: ?>
                    <i class="bi bi-person-circle"></i>
                  <?php endif; ?>
                  Profil
                </a>
              </li>
              <li class="nav-item"><a href="<?php echo BASE; ?>logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
            <?php else: ?>
              <li class="nav-item"><a href="<?php echo BASE; ?>login.php" class="nav-link"><i class="bi bi-box-arrow-in-right"></i> Masuk</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </nav>

      <aside class="app-sidebar bg-body-secondary shadow">
        <div class="sidebar-brand">
          <a href="<?php echo BASE; ?>index.php" class="brand-link">
            <img src="<?php echo BASE; ?>assets/img/dakwah.svg" alt="Logo HMI" class="brand-image">
            <span class="brand-text fw-light">HMI Kom. FDS</span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
              <li class="nav-item"><a href="<?php echo BASE; ?>index.php" class="nav-link<?php echo act('home'); ?>"><i class="nav-icon bi bi-house-door"></i><p>Home</p></a></li>
              <li class="nav-item"><a href="<?php echo BASE; ?>tentang.php" class="nav-link<?php echo act('tentang'); ?>"><i class="nav-icon bi bi-info-circle"></i><p>Tentang HMI</p></a></li>
              <li class="nav-item"><a href="<?php echo BASE; ?>struktur.php" class="nav-link<?php echo act('struktur'); ?>"><i class="nav-icon bi bi-diagram-3"></i><p>Struktur</p></a></li>
              <li class="nav-item"><a href="<?php echo BASE; ?>artikel-jurnal.php" class="nav-link<?php echo act('artikel'); ?>"><i class="nav-icon bi bi-book"></i><p>Artikel / Jurnal</p></a></li>
              <li class="nav-item"><a href="<?php echo BASE; ?>agenda.php" class="nav-link<?php echo act('agenda'); ?>"><i class="nav-icon bi bi-calendar-event"></i><p>Agenda</p></a></li>
              <li class="nav-item"><a href="<?php echo BASE; ?>cari.php" class="nav-link<?php echo act('cari'); ?>"><i class="nav-icon bi bi-search"></i><p>Pencarian</p></a></li>

              <?php if (is_login()): ?>
                <li class="nav-header">ANGGOTA</li>
                <li class="nav-item">
                  <a href="<?php echo BASE; ?>profil.php" class="nav-link<?php echo act('profil'); ?>">
                    <i class="nav-icon bi bi-person"></i>
                    <p>Profil Saya</p></a>
                </li>
                <li class="nav-item"><a href="<?php echo BASE; ?>kader/jurnal-saya.php" class="nav-link<?php echo act('jurnal-saya'); ?>"><i class="nav-icon bi bi-file-earmark-text"></i><p>Jurnal Saya</p></a></li>
                <li class="nav-item"><a href="<?php echo BASE; ?>kader/artikel-saya.php" class="nav-link<?php echo act('artikel-saya'); ?>"><i class="nav-icon bi bi-newspaper"></i><p>Artikel Saya</p></a></li>
                <li class="nav-item"><a href="<?php echo BASE; ?>logout.php" class="nav-link"><i class="nav-icon bi bi-box-arrow-right"></i><p>Keluar</p></a></li>
              <?php else: ?>
                <li class="nav-header">AKUN</li>
                <li class="nav-item"><a href="<?php echo BASE; ?>login.php" class="nav-link"><i class="nav-icon bi bi-box-arrow-in-right"></i><p>Masuk</p></a></li>
              <?php endif; ?>

              <?php if (is_admin()): ?>
                <li class="nav-header">ADMIN</li>
                <li class="nav-item"><a href="<?php echo BASE; ?>admin/index.php" class="nav-link<?php echo act('dashboard'); ?>"><i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p></a></li>
                <li class="nav-item"><a href="<?php echo BASE; ?>admin/kelola-kader.php" class="nav-link<?php echo act('kelola-kader'); ?>"><i class="nav-icon bi bi-people"></i><p>Kelola Kader</p></a></li>
                <li class="nav-item"><a href="<?php echo BASE; ?>admin/kelola-artikel.php" class="nav-link<?php echo act('kelola-artikel'); ?>"><i class="nav-icon bi bi-newspaper"></i><p>Kelola Artikel</p></a></li>
                <li class="nav-item"><a href="<?php echo BASE; ?>admin/kelola-jurnal.php" class="nav-link<?php echo act('kelola-jurnal'); ?>"><i class="nav-icon bi bi-journal-check"></i><p>Kelola Jurnal</p></a></li>
                <li class="nav-item"><a href="<?php echo BASE; ?>admin/kelola-agenda.php" class="nav-link<?php echo act('kelola-agenda'); ?>"><i class="nav-icon bi bi-calendar-check"></i><p>Kelola Agenda</p></a></li>
                <li class="nav-item"><a href="<?php echo BASE; ?>admin/kelola-struktur.php" class="nav-link<?php echo act('kelola-struktur'); ?>"><i class="nav-icon bi bi-diagram-3"></i><p>Kelola Struktur</p></a></li>
                <li class="nav-item"><a href="<?php echo BASE; ?>admin/edit-tentang.php" class="nav-link<?php echo act('edit-tentang'); ?>"><i class="nav-icon bi bi-pencil-square"></i><p>Edit Tentang HMI</p></a></li>
              <?php endif; ?>
            </ul>
          </nav>
        </div>
      </aside>

      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6"><h1 class="mb-0 fs-3"><?php echo e($title); ?></h1></div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?php echo BASE; ?>index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($title); ?></li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <?php $flash = flash_get(); if ($flash !== ''): ?>
              <div class="alert alert-info"><?php echo e($flash); ?></div>
            <?php endif; ?>
