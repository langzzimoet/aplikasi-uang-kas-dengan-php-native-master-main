<?php
require 'connection.php';
checkLogin();
$pengeluaran = mysqli_query($conn, "SELECT * FROM pengeluaran INNER JOIN user ON pengeluaran.id_user = user.id_user");

// Get pengeluaran data per bulan for pie chart
$pengeluaran_per_bulan = array();
$months = array(
  1 => 'Januari',
  2 => 'Februari',
  3 => 'Maret',
  4 => 'April',
  5 => 'Mei',
  6 => 'Juni',
  7 => 'Juli',
  8 => 'Agustus',
  9 => 'September',
  10 => 'Oktober',
  11 => 'November',
  12 => 'Desember'
);

// Initialize all 12 months with 0
$current_year = date('Y');
for ($bulan = 1; $bulan <= 12; $bulan++) {
  $bulan_tahun = str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-' . $current_year;
  $pengeluaran_per_bulan[$bulan_tahun] = array(
    'label' => $months[$bulan] . ' ' . $current_year,
    'total' => 0,
    'bulan_key' => $bulan
  );
}

// Get actual pengeluaran data
$pengeluaran_list = mysqli_query($conn, "SELECT * FROM pengeluaran WHERE YEAR(FROM_UNIXTIME(tanggal_pengeluaran)) = $current_year ORDER BY tanggal_pengeluaran DESC");
foreach ($pengeluaran_list as $p) {
  $bulan_tahun = date('m-Y', $p['tanggal_pengeluaran']);
  $bulan_key = (int)date('m', $p['tanggal_pengeluaran']);

  if (isset($pengeluaran_per_bulan[$bulan_tahun])) {
    $pengeluaran_per_bulan[$bulan_tahun]['total'] += $p['jumlah_pengeluaran'];
  }
}

// Sort by month order (Januari to Desember)
ksort($pengeluaran_per_bulan);

// Get uang kas data per bulan for comparison
$uang_kas_per_bulan = array();
for ($bulan = 1; $bulan <= 12; $bulan++) {
  $bulan_tahun = str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-' . $current_year;
  $uang_kas_per_bulan[$bulan_tahun] = array(
    'label' => $months[$bulan] . ' ' . $current_year,
    'total' => 0,
    'bulan_key' => $bulan
  );
}

// Get actual uang kas data
$uang_kas_list = mysqli_query($conn, "SELECT * FROM uang_kas INNER JOIN bulan_pembayaran ON uang_kas.id_bulan_pembayaran = bulan_pembayaran.id_bulan_pembayaran WHERE bulan_pembayaran.tahun = $current_year ORDER BY bulan_pembayaran.tahun DESC, FIELD(bulan_pembayaran.nama_bulan, 'januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember') DESC");
foreach ($uang_kas_list as $uk) {
  $bulan_key = array_search(strtolower($uk['nama_bulan']), array_map('strtolower', $months)) ?: 1;
  $bulan_tahun = str_pad($bulan_key, 2, '0', STR_PAD_LEFT) . '-' . $uk['tahun'];

  if (isset($uang_kas_per_bulan[$bulan_tahun])) {
    $uang_kas_per_bulan[$bulan_tahun]['total'] += ($uk['minggu_ke_1'] + $uk['minggu_ke_2'] + $uk['minggu_ke_3'] + $uk['minggu_ke_4']);
  }
}

// Sort by month order
ksort($uang_kas_per_bulan);

if (isset($_POST['btnAddPengeluaran'])) {
  if (addPengeluaran($_POST) > 0) {
    setAlert("Pengeluaran has been added", "Successfully added", "success");
    header("Location: pengeluaran.php");
  }
}

if (isset($_POST['btnEditPengeluaran'])) {
  if (editPengeluaran($_POST) > 0) {
    setAlert("Pengeluaran has been changed", "Successfully changed", "success");
    header("Location: pengeluaran.php");
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <?php include 'include/css.php'; ?>
  <title>Pengeluaran</title>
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
  <!-- Chart.js untuk Pie Chart -->
  <script src="assets/vendor/chart/chart.min.js"></script>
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
              <h1 class="m-0 text-dark">Pengeluaran</h1>
            </div><!-- /.col -->
            <div class="col-sm text-right">
              <?php if ($_SESSION['id_jabatan'] !== '3'): ?>
                <button class="btn btn-primary" data-toggle="modal" data-target="#tambahPengeluaranModal"><i class="fas fa-fw fa-plus"></i> Tambah Pengeluaran</button>
                <!-- Modal -->
                <div class="modal fade text-left" id="tambahPengeluaranModal" tabindex="-1" role="dialog" aria-labelledby="tambahPengeluaranModalLabel" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <form method="post">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="tambahPengeluaranModalLabel">Tambah Pengeluaran</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <div class="form-group">
                            <label for="jumlah_pengeluaran">Jumlah Pengeluaran</label>
                            <input type="number" name="jumlah_pengeluaran" id="jumlah_pengeluaran" required class="form-control" placeholder="Rp.">
                          </div>
                          <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" required class="form-control"></textarea>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-fw fa-times"></i> Close</button>
                          <button type="submit" name="btnAddPengeluaran" class="btn btn-primary"><i class="fas fa-fw fa-save"></i> Save</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              <?php endif ?>
            </div>
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->

      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg">
              <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped" id="table_id">
                  <thead>
                    <tr>
                      <th>No.</th>
                      <th>Username</th>
                      <th>Keterangan</th>
                      <th>Tanggal Pengeluaran</th>
                      <th>Jumlah Pengeluaran</th>
                      <?php if ($_SESSION['id_jabatan'] !== '3'): ?>
                        <th>Aksi</th>
                      <?php endif ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($pengeluaran as $dp): ?>
                      <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $dp['username']; ?></td>
                        <td><?= $dp['keterangan']; ?></td>
                        <td><?= date("d-m-Y, H:i:s", $dp['tanggal_pengeluaran']); ?></td>
                        <td>Rp. <?= number_format($dp['jumlah_pengeluaran']); ?></td>
                        <?php if ($_SESSION['id_jabatan'] !== '3'): ?>
                          <td>
                            <a href="" class="badge badge-success" data-toggle="modal" data-target="#editPengeluaranModal<?= $dp['id_pengeluaran']; ?>"><i class="fas fa-fw fa-edit"></i> Ubah</a>
                            <div class="modal fade text-left" id="editPengeluaranModal<?= $dp['id_pengeluaran']; ?>" tabindex="-1" role="dialog" aria-labelledby="editPengeluaranModalLabel<?= $dp['id_pengeluaran']; ?>" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <form method="post">
                                  <input type="hidden" name="id_pengeluaran" value="<?= $dp['id_pengeluaran']; ?>">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="editPengeluaranModalLabel<?= $dp['id_pengeluaran']; ?>">Ubah Pengeluaran</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                      <div class="form-group">
                                        <label for="jumlah_pengeluaran<?= $dp['id_pengeluaran']; ?>">Jumlah Pengeluaran</label>
                                        <input type="number" name="jumlah_pengeluaran" id="jumlah_pengeluaran<?= $dp['id_pengeluaran']; ?>" required class="form-control" placeholder="Rp." value="<?= $dp['jumlah_pengeluaran']; ?>">
                                      </div>
                                      <div class="form-group">
                                        <label for="keterangan<?= $dp['id_pengeluaran']; ?>">Keterangan</label>
                                        <textarea name="keterangan" id="keterangan<?= $dp['id_pengeluaran']; ?>" required class="form-control"><?= $dp['keterangan']; ?></textarea>
                                      </div>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-fw fa-times"></i> Close</button>
                                      <button type="submit" name="btnEditPengeluaran" class="btn btn-primary"><i class="fas fa-fw fa-save"></i> Save</button>
                                    </div>
                                  </div>
                                </form>
                              </div>
                            </div>
                            <?php if ($_SESSION['id_jabatan'] == '1'): ?>
                              <a href="hapus_pengeluaran.php?id_pengeluaran=<?= $dp['id_pengeluaran']; ?>" class="badge badge-danger btn-delete" data-nama="Pengeluaran : Rp. <?= number_format($dp['jumlah_pengeluaran']); ?> | <?= $dp['keterangan']; ?>"><i class="fas fa-fw fa-trash"></i> Hapus</a>
                            <?php endif ?>
                          </td>
                        <?php endif ?>
                      </tr>
                    <?php endforeach ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Line Chart Section - Total Pengeluaran Per Bulan -->
      <section class="content mt-4">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg">
              <div class="card shadow">
                <div class="card-header bg-primary">
                  <h3 class="card-title">Grafik Garis: Total Pengeluaran Per Bulan (Januari - Desember)</h3>
                </div>
                <div class="card-body">
                  <canvas id="comparisonChart" style="min-height: 400px; height: 400px; max-height: 400px;"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Pie Chart Section -->
      <section class="content mt-4">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-8">
              <div class="card shadow">
                <div class="card-header bg-success">
                  <h3 class="card-title">Pie Chart - Perbandingan Pemasukan vs Pengeluaran</h3>
                </div>
                <div class="card-body">
                  <canvas id="pengeluaranChart" style="min-height: 300px; height: 300px; max-height: 300px;"></canvas>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card shadow">
                <div class="card-header bg-info">
                  <h3 class="card-title">Ringkasan Keuangan</h3>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-striped table-sm">
                      <tbody>
                        <?php
                        $total_pengeluaran = 0;
                        foreach ($pengeluaran_per_bulan as $pb):
                          $total_pengeluaran += $pb['total'];
                        endforeach;

                        $total_uang_kas = 0;
                        foreach ($uang_kas_per_bulan as $uk):
                          $total_uang_kas += $uk['total'];
                        endforeach;

                        $selisih = $total_uang_kas - $total_pengeluaran;
                        ?>
                        <tr>
                          <td><strong>Total Pemasukan</strong></td>
                          <td class="text-right"><span class="badge badge-success">Rp. <?= number_format($total_uang_kas); ?></span></td>
                        </tr>
                        <tr>
                          <td><strong>Total Pengeluaran</strong></td>
                          <td class="text-right"><span class="badge badge-danger">Rp. <?= number_format($total_pengeluaran); ?></span></td>
                        </tr>
                        <tr class="bg-light">
                          <td><strong>Selisih</strong></td>
                          <td class="text-right">
                            <?php if ($selisih >= 0): ?>
                              <span class="badge badge-success">Rp. <?= number_format($selisih); ?></span>
                            <?php else: ?>
                              <span class="badge badge-warning">Rp. <?= number_format(abs($selisih)); ?></span>
                            <?php endif ?>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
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

  <script>
    $(document).ready(function() {
      // Line Chart untuk Total Pengeluaran Per Bulan
      const comparisonChartCanvas = $('#comparisonChart').get(0).getContext('2d');

      const comparisonData = {
        labels: [
          <?php foreach ($pengeluaran_per_bulan as $pb) {
            $label_parts = explode(' ', $pb['label']);
            echo "'" . $label_parts[0] . "',";
          } ?>
        ],
        datasets: [{
          label: 'Total Pengeluaran',
          data: [
            <?php foreach ($pengeluaran_per_bulan as $pb) {
              echo $pb['total'] . ",";
            } ?>
          ],
          borderColor: '#dc3545',
          backgroundColor: 'rgba(220, 53, 69, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#dc3545',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7
        }]
      };

      const comparisonOptions = {
        maintainAspectRatio: true,
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return 'Rp. ' + new Intl.NumberFormat('id-ID').format(value);
              }
            }
          }
        },
        plugins: {
          legend: {
            position: 'top'
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                let label = context.dataset.label || '';
                if (label) {
                  label += ': ';
                }
                const value = context.parsed.y || 0;
                label += 'Rp. ' + new Intl.NumberFormat('id-ID').format(value);
                return label;
              }
            }
          }
        }
      };

      new Chart(comparisonChartCanvas, {
        type: 'line',
        data: comparisonData,
        options: comparisonOptions
      });

      // Pie Chart untuk Perbandingan Pemasukan vs Pengeluaran
      const pengeluaranChartCanvas = $('#pengeluaranChart').get(0).getContext('2d');

      // Hitung total pemasukan dan pengeluaran
      let totalPemasukan = 0;
      let totalPengeluaran = 0;

      <?php
      $total_pemasukan = 0;
      $total_pengeluaran = 0;
      foreach ($uang_kas_per_bulan as $uk) {
        $total_pemasukan += $uk['total'];
      }
      foreach ($pengeluaran_per_bulan as $pb) {
        $total_pengeluaran += $pb['total'];
      }
      ?>

      totalPemasukan = <?= $total_pemasukan; ?>;
      totalPengeluaran = <?= $total_pengeluaran; ?>;

      const pengeluaranData = {
        labels: [
          'Pemasukan (Uang Kas)',
          'Pengeluaran'
        ],
        datasets: [{
          data: [
            totalPemasukan,
            totalPengeluaran
          ],
          backgroundColor: [
            '#28a745',
            '#dc3545'
          ],
          borderColor: '#fff',
          borderWidth: 2
        }]
      };

      const pengeluaranOptions = {
        maintainAspectRatio: true,
        responsive: true,
        legend: {
          position: 'bottom'
        },
        plugins: {
          tooltip: {
            callbacks: {
              label: function(context) {
                let label = context.label || '';
                if (label) {
                  label += ': ';
                }
                const value = context.parsed || 0;
                label += 'Rp. ' + new Intl.NumberFormat('id-ID').format(value);
                return label;
              }
            }
          }
        }
      };

      new Chart(pengeluaranChartCanvas, {
        type: 'pie',
        data: pengeluaranData,
        options: pengeluaranOptions
      });
    });
  </script>
</body>

</html>