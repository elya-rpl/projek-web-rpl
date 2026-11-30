<?php
session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
  echo "<script>
          alert('login dulu');
          document.location.href = 'login.php';
          </script>";
  exit;
}

// membatasi halaman sesuai user login
if ($_SESSION["level"] != 1 and $_SESSION["level"] != 2 ) {
  echo "<script>
          alert('Perhatian anda tidak punya hak akses');
          document.location.href = 'crud-modal.php';
          </script>";
  exit;
}

$tittle = 'Daftar Barang';

include 'layout/header.php';

$data_barang = select("SELECT * FROM barang ORDER BY id_barang ASC");
?>

<div class="container mt-5">
    <h1 class="text-center">DATA BARANG</h1>
</div>
<!-- /.card-header -->

    <a href="tambah-barang.php" class="btn btn-primary mb-1">Tambah</a>

    <table id="example" class="table table-striped table-bordered">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Nama Barang</th>
          <th scope="col">Jumlah Barang</th>
          <th scope="col">Harga Barang</th>
          <th scope="col">Barcode</th>
          <th scope="col">tanggal</th>
          <th scope="col">aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; ?>
        <?php foreach ($data_barang as $barang) : ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $barang['nama']; ?></td>
          <td><?= $barang['jumlah']; ?></td>
          <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
          <td class="text-center">
                <?php if (!empty($barang['barcode'])) : ?>
                    <!-- Ubah class menjadi js-barcode agar mudah dipanggil script -->
                    <svg class="js-barcode" data-value="<?= htmlspecialchars($barang['barcode']); ?>"></svg>
                    <div class="small">
                        <?= htmlspecialchars($barang['barcode']); ?>
                    </div>
                <?php else : ?>
                    <span class="text-danger">
                        Barcode belum tersedia
                    </span>
                <?php endif; ?>
          </td>
          <td><?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?></td>
          <td width="15%" class="text-center">
               <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-success">Ubah</a>
               <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-danger" onclick="return confirm('Yakin Data Barang Akan Dihapus.');">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody> 
    </table>
</div>

<?php include 'layout/footer.php'; ?>

<!-- Optional JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<!-- 1. Muat Library JsBarcode -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<!-- 2. Jalankan Script untuk merender SVG barcode secara otomatis -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
      document.querySelectorAll(".js-barcode").forEach(function(el) {
          let value = el.getAttribute("data-value");
          if (value) {
              JsBarcode(el, value, {
                  format: "CODE128",
                  width: 1.5,
                  height: 40,
                  displayValue: false // Sembunyikan text di dalam svg karena sudah ada div di bawahnya
              });
          }
      });
  });
</script>

</body>
</html>