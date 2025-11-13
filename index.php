<?php
require 'connection.php';
checkLogin();
$jml_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(id_siswa) as jml_siswa FROM siswa"));
$jml_siswa = $jml_siswa['jml_siswa'];

$jml_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(id_user) as jml_user FROM user"));
$jml_user = $jml_user['jml_user'];

$jml_jabatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(id_jabatan) as jml_jabatan FROM jabatan"));
$jml_jabatan = $jml_jabatan['jml_jabatan'];

$jml_pengeluaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT sum(jumlah_pengeluaran) as jml_pengeluaran FROM pengeluaran"));
$jml_pengeluaran = $jml_pengeluaran['jml_pengeluaran'];

$jml_uang_kas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT sum(minggu_ke_1 + minggu_ke_2 + minggu_ke_3 + minggu_ke_4) as jml_uang_kas FROM uang_kas"));
$jml_uang_kas = $jml_uang_kas['jml_uang_kas'];
?>

<!DOCTYPE html>
<html>

<head>
  <?php include 'include/css.php'; ?>
  <title>Dashboard</title>
  <style>
    .header-custom {
      background-color: #ADD8E6;
      padding: 20px;
      text-align: right;
      border-bottom: 2px solid #87CEEB;
      margin-bottom: 20px;
    }

    .header-custom img {
      height: 60px;
      margin-right: 15px;
      vertical-align: middle;
    }

    .header-custom h1 {
      display: inline-block;
      margin: 0;
      vertical-align: middle;
      font-weight: bold;
      color: #333;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Custom Header -->
    <div class="header-custom">
      <img id="logo" src="assets/img/img_properties/kasyuk.png" alt="Logo Kasyuk">
      <h1>KASYUK</h1>
    </div>

    <?php include 'include/navbar.php'; ?>

    <?php include 'include/sidebar.php'; ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm">
              <h1 class="m-0 text-dark">Dashboard</h1>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <?php if ($_SESSION['id_jabatan'] == '1'): ?>
              <div class="col-lg-4">
                <div class="card shadow">
                  <div class="card-body">
                    <h5><i class="fas fa-fw fa-cog"></i> Jabatan</h5>
                    <h6 class="text-muted">Jumlah Jabatan: <?= $jml_jabatan; ?></h6>
                    <a href="jabatan.php" class="btn btn-info"><i class="fas fa-fw fa-align-justify"></i></a>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="card shadow">
                  <div class="card-body">
                    <h5><i class="fas fa-fw fa-users"></i> User</h5>
                    <h6 class="text-muted">Jumlah User: <?= $jml_user; ?></h6>
                    <a href="user.php" class="btn btn-info"><i class="fas fa-fw fa-align-justify"></i></a>
                  </div>
                </div>
              </div>
            <?php endif ?>
            <div class="col-lg-4">
              <div class="card shadow">
                <div class="card-body">
                  <h5><i class="fas fa-fw fa-user-tie"></i> Siswa</h5>
                  <h6 class="text-muted">Jumlah Siswa: <?= $jml_siswa; ?></h6>
                  <a href="siswa.php" class="btn btn-info"><i class="fas fa-fw fa-align-justify"></i></a>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card shadow">
                <div class="card-body">
                  <h5><i class="text-success fas fa-fw fa-caret-up"></i> <i class="text-success fas fa-fw fa-dollar-sign"></i> Uang Kas</h5>
                  <h6 class="text-muted">Jumlah Uang Kas: Rp. <?= number_format($jml_uang_kas - $jml_pengeluaran); ?></h6>
                  <a href="uang_kas.php" class="btn btn-info"><i class="fas fa-fw fa-align-justify"></i></a>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card shadow">
                <div class="card-body">
                  <h5><i class="text-danger fas fa-fw fa-caret-down"></i><i class="text-danger fas fa-fw fa-dollar-sign"></i> Pengeluaran</h5>
                  <h6 class="text-muted">Jumlah Pengeluaran: Rp. <?= number_format($jml_pengeluaran); ?></h6>
                  <a href="pengeluaran.php" class="btn btn-info"><i class="fas fa-fw fa-align-justify"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
      <div class="text-center">
        <strong>Hubungi Kami</strong>
        <div class="mt-2">
          <a href="mailto:" class="mr-3" title="Email">
            <i class="fas fa-envelope fa-lg"></i> <span id="email-name">your-email@example.com</span>
          </a>
          <a href="https://instagram.com/" class="ml-3" title="Instagram">
            <i class="fab fa-instagram fa-lg"></i> <span id="instagram-name">your-instagram</span>
          </a>
        </div>
      </div>
    </footer>

  </div>
</body>

</html>