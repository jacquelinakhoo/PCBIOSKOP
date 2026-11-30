<?php 
$query = new App\Models\DataQuery;
$globalSettings = $query->getWhere('settings', ['SettingID' => 1]);

$siteName = $globalSettings ? $globalSettings->BusinessName : 'CinemaApp';
$siteIcon = $globalSettings ? $globalSettings->Icon : 'favicon.png';
$siteLogo = $globalSettings ? $globalSettings->Logo : 'logo.png';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?= $siteName ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons (Dynamic) -->
  <link href="{{ asset('assets/img/'.$siteIcon) }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="/" class="logo d-flex align-items-center">
        <!-- Dynamic Logo and Name -->
        <img src="{{ asset('assets/img/'.$siteLogo) }}" alt="Logo">
        <span class="d-none d-lg-block"><?= $siteName ?></span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ asset('assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
            <!-- DYNAMIC USERNAME FROM SESSION -->
            <span class="d-none d-md-block dropdown-toggle ps-2"><?= session('Username') ?></span>
          </a><!-- End Profile Image Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?= session('Username') ?></h6>
              <!-- DYNAMIC ROLE FROM SESSION -->
              <span><?= session('Role') ?></span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            
            <!-- Settings Button (Admin Only) -->
            <?php if(session('Role') == 'admin') { ?>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="/admin/settings">
                <i class="bi bi-gear"></i>
                <span>Website Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <?php } ?>

            <!-- Logout Button -->
            <li>
              <a class="dropdown-item d-flex align-items-center" href="/logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->