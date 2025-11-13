<?php
require 'connection.php';
checkLogin();
$riwayat_pengeluaran = mysqli_query($conn, "SELECT * FROM riwayat_pengeluaran INNER JOIN user ON riwayat_pengeluaran.id_user = user.id_user ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html>

<head>
  <?php include 'include/css.php'; ?>
  <title>Riwayat_pengeluaran Uang Kas</title>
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
              <h1 class="m-0 text-dark">Riwayat Pengeluaran Uang Kas</h1>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <div class="table-responsive">
            <table class="table table-striped table-hover" id="table_id">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Username</th>
                  <th>Pesan</th>
                  <th>Tanggal</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; ?>
                <?php foreach ($riwayat_pengeluaran as $dr): ?>
                  <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $dr['username']; ?></td>
                    <td><?= $dr['aksi']; ?></td>
                    <td><?= date('d-m-Y, H:i:s', $dr['tanggal']); ?></td>
                  </tr>
                <?php endforeach ?>
              </tbody>
            </table>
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