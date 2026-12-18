<?php
session_start();
require_once __DIR__ . '/inc/auth.php';

if (isset($_POST['clogin']) && !csrf_check()) {
  echo "<script>alert('Token tidak valid. Silakan muat ulang halaman!');</script>";
} elseif(isset($_POST['clogin'])){

  $tuser=trim($_POST['tuser'] ?? '');
  $password=$_POST['tpass'] ?? '';

  require_once 'config.php';
  $db=new Database();

  $d=$db->get("users",['user'=>$tuser]);
  $cocok=false;

  if($d){
    $simpan=$d['pass'];
    if(password_verify($password,$simpan)){
      $cocok=true;
    }elseif(preg_match('/^[a-f0-9]{32}$/i',$simpan) && hash_equals($simpan,md5($password))){
      // Migrasi otomatis password lama (md5) ke hash baru
      $cocok=true;
      $db->save('users',['pass'=>password_hash($password,PASSWORD_DEFAULT)],['id'=>$d['id']]);
    }
  }

  if($cocok){
    $role=$d['role'];
    unset($_SESSION['admin'], $_SESSION['kader']);
    $_SESSION[$role]=true;
    $_SESSION['user_id']=$d['id'];
    header("location: ./$role");
  }else{
    echo "<script>alert('Username atau Password salah!');</script>";
  }

  // $sql="select count(*) from users where user='$tuser' and pass=md5('$tpass')";
  // $conn->query($sql)


}


?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>HMI Komisariat Dakwah &amp; Saintek | Masuk</title>
    <link rel="icon" href="./assets/img/dakwah.svg" type="image/svg+xml" />

    <!--begin::Theme Init-->
    <script>
      // Tema selalu terang: card putih, tulisan hitam
      try { localStorage.removeItem('lte-theme'); } catch {}
      document.documentElement.setAttribute('data-bs-theme', 'light');
      document.documentElement.style.colorScheme = 'light';
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | Login Page" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
    <style>
      body.bg-hmi {
        background: linear-gradient(135deg, #ffffff 0%, #008000 100%) !important;
      }
      .app-content-header,
      .app-footer {
        background: rgba(255, 255, 255, 0.92);
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
      }
      /* Hanya dua warna: hijau #008000 dan putih */
      .app-sidebar,
      .app-sidebar.bg-body-secondary {
        background: #008000 !important;
        color: #ffffff !important;
      }
      .app-sidebar .brand-link,
      .app-sidebar .brand-text,
      .app-sidebar .nav-header,
      .app-sidebar .nav-link,
      .app-sidebar .nav-link p {
        color: #ffffff !important;
      }
      .app-sidebar .nav-link.active { background: #ffffff !important; }
      .app-sidebar .nav-link.active,
      .app-sidebar .nav-link.active p { color: #008000 !important; }
      .app-header { background: #ffffff !important; }
      .btn-primary,
      .btn-success,
      .btn-warning,
      .btn-danger {
        background: #008000 !important;
        border-color: #008000 !important;
        color: #ffffff !important;
      }
      .text-primary,
      .text-success,
      .text-warning,
      .text-danger { color: #008000 !important; }
    </style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="login-page bg-hmi">
    <main class="login-box">
      <div class="login-logo text-center">
        <a href="./index.php">
          <img src="./assets/img/dakwah.svg" alt="Logo HMI" style="width:70px;height:auto;display:block;margin:0 auto 0.5rem">
          <b>HMI</b><br>
          <small class="fs-6 fw-normal">Komisariat Dakwah &amp; Saintek</small>
        </a>
      </div>
      <!-- /.login-logo -->
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Masukan Username dan Password</p>

          <form action="#" method="post">
            <?php echo csrf_input(); ?>
            <label class="visually-hidden" for="loginEmail">Username</label>
            <div class="input-group mb-3">
              <input id="loginEmail" type="text" class="form-control" placeholder="Username" name="tuser"
              required />
              <div class="input-group-text">
                <span class="bi bi-people"></span>
              </div>
            </div>
            <label class="visually-hidden" for="loginPassword">Password</label>
            <div class="input-group mb-3">
              <input
                id="loginPassword"
                type="password"
                class="form-control"
                placeholder="Password"
                name="tpass"
                required
              />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <!--begin::Row-->
            <div class="row">
              <div class="col-8">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                  <label class="form-check-label" for="flexCheckDefault"> Ingat saya</label>
                </div>
              </div>
              <!-- /.col -->
              <div class="col-4">
                <div class="d-grid gap-2">
                  <input type="submit" class="btn btn-primary" name="clogin" value="Masuk">
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>

          
          <!-- /.social-auth-links -->

          <p class="mb-0 text-center text-body-secondary" style="font-size:.85rem">
            HMI Komisariat Dakwah &amp; Saintek
          </p>
        </div>
        <!-- /.login-card-body -->
      </div>
    </main>
    <!-- /.login-box -->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="./assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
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
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
    <!--end::Color Mode Toggle-->

    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
