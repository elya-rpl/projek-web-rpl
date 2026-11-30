<?php
session_start();

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$title = 'Daftar Barang';

// Proses Filter Data berdasarkan tanggal
if (isset($_POST['filter'])) {
    $tgl_awal = strip_tags($_POST['tgl_awal'] . ' 00:00:00');
    $tgl_akhir = strip_tags($_POST['tgl_akhir'] . ' 23:59:59');

    $query_tampil = mysqli_query($koneksi, "SELECT * FROM barang WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_barang DESC");
} else {
    $query_tampil = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Data Barang</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar Atas -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index.php" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php" class="brand-link">
      <span class="brand-text font-weight-light ml-2">AdminLTE 3</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <div class="image">
          <i class="fas fa-user-circle fa-2x text-white ml-1"></i>
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-header">DAFTAR MENU</li>
          <li class="nav-item">
            <a href="index.php" class="nav-link active">
              <i class="nav-icon fas fa-box"></i>
              <p>Data Barang</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="mahasiswa.php" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>Data Mahasiswa</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="crud-modal.php" class="nav-link">
              <i class="nav-icon fas fa-user-cog"></i>
              <p>Data Akun</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="logout.php" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content-header border-bottom mb-3">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><i class="fas fa-list"></i> Data Barang</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Data Barang</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <?php
        $q_jenis = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang");
        $d_jenis = mysqli_fetch_assoc($q_jenis);

        $q_stok = mysqli_query($koneksi, "SELECT SUM(jumlah) as total_stok FROM barang");
        $d_stok = mysqli_fetch_assoc($q_stok);

        $q_barcode = mysqli_query($koneksi, "SELECT COUNT(barcode) as total_barcode FROM barang");
        $d_barcode = mysqli_fetch_assoc($q_barcode);

        $q_harga = mysqli_query($koneksi, "SELECT SUM(harga) as total_harga FROM barang");
        $d_harga = mysqli_fetch_assoc($q_harga);
        ?>

        <!-- Small Box Statistik -->
        <div class="row">
          <!-- Kotak 1: Total Barang (Biru) -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $d_jenis['total']; ?></h3>
                <p>Total Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-shopping-bag"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          
          <!-- Kotak 2: Total Stok (Hijau) -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?= $d_stok['total_stok'] ?? 0; ?></h3>
                <p>Total Stok</p>
              </div>
              <div class="icon">
                <i class="fas fa-chart-bar"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          
          <!-- Kotak 3: Total Barcode (Kuning) -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?= $d_barcode['total_barcode']; ?></h3>
                <p>Total Barcode</p>
              </div>
              <div class="icon">
                <i class="fas fa-barcode"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          
          <!-- Kotak 4: Total Harga/Uang (Merah) - Menggunakan tag h3 murni agar ukurannya seragam -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>Rp. <?= number_format($d_harga['total_harga'] ?? 0, 0, ',', '.'); ?></h3>
                <p>Total Harga Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Tabel Data Barang -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Tabel Data Barang</h3>
          </div>
          <div class="card-body">
            <!-- Tombol Tambah Barang -->
            <a href="tambah-barang.php" class="btn btn-primary btn-sm mb-2">
              <i class="fas fa-plus"></i> Tambah Barang
            </a>
            
            <!-- Tombol Filter Data -->
            <button type="button" class="btn btn-success btn-sm mb-2 ml-1" data-toggle="modal" data-target="#modalFilter">
              <i class="fas fa-search"></i> Filter Data
            </button>

            <table id="example2" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Jumlah</th>
                  <th>Harga</th>
                  <th>Barcode</th>
                  <th>Tanggal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                while ($data = mysqli_fetch_assoc($query_tampil)) {
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($data['nama']); ?></td>
                  <td><?= $data['jumlah']; ?></td>
                  <td>Rp. <?= number_format($data['harga'], 0, ',', '.'); ?></td>
                  
                  <!-- Kolom Barcode Digital -->
                  <td class="text-center">
                    <?php if (!empty($data['barcode'])) : ?>
                        <svg class="barcode-item" data-value="<?= $data['barcode']; ?>"></svg>
                        <div style="font-size: 12px; font-weight: bold;"><?= $data['barcode']; ?></div>
                    <?php else : ?>
                        <span class="text-danger">Kosong</span>
                    <?php endif; ?>
                  </td>

                  <td><?= $data['tanggal']; ?></td>
                  <td class="text-center">
                    <!-- Tombol Ubah -->
                    <a href="ubah-barang.php?id_barang=<?= $data['id_barang']; ?>" class="btn btn-success btn-sm">
                      <i class="fas fa-edit"></i> Ubah
                    </a>
                    <!-- Tombol Hapus -->
                    <a href="hapus-barang.php?id=<?= $data['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                      <i class="fas fa-trash"></i> Hapus
                    </a>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </section>
  </div>

  <footer class="main-footer">
    <strong>Copyright &copy; 2026 AdminLTE 3.</strong> All rights reserved.
  </footer>
</div>

<!-- Modal Filter Data -->
<div class="modal fade" id="modalFilter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-search"></i> Filter Data</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label for="tgl_awal">Tanggal Awal</label>
            <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" required>
          </div>
          <div class="form-group">
            <label for="tgl_akhir">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success btn-sm" name="filter">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- REQUIRED SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- Script JSBarcode untuk merender barcode otomatis -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        JsBarcode(".barcode-item").options({
            format: "CODE128",
            width: 1.5,
            height: 35,
            displayValue: false
        }).init();
    });
</script>

</body>
</html>