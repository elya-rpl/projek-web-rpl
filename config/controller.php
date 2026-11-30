
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Membatasi halaman sebelum login
if (
    !isset($_SESSION['login']) &&
    basename($_SERVER['PHP_SELF']) !== 'login.php'
) {
    header('Location: login.php');
    exit;
}

$db = mysqli_connect("localhost", "root", "", "crud-php");

if (!$db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function select($query) {
    global $db;
    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}



//fungsi menambahkan (create)
function create_barang($post)
{
    global $db;

    $nama = $post['nama'];
    $jumlah = $post['jumlah'];
    $harga = $post['harga'];

    // Membuat barcode otomatis
    $barcode = rand(100000, 999999);

    // Menyimpan barang beserta barcode
    $query = "INSERT INTO barang
    (nama, jumlah, harga, barcode)
    VALUES
    ('$nama', '$jumlah', '$harga', '$barcode')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
// fungsi mengubah data barang
function update_barang($POST)
{
    global $db;

    $id_barang = $POST['id_barang'];
    $nama      = $POST['nama'];
    $jumlah    = $POST['jumlah'];
    $harga     = $POST['harga'];

    // query ubah data (pastikan tanpa tanda petik di nama tabel barang)
    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
// fungsi menghapus data barang
function delete_barang($id_barang)
{
    global $db;

    // query hapus data barang
    $query = "DELETE FROM barang WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menambahkan data mahasiswa
function create_mahasiswa($POST)
{
    global $db;

    $nama = $POST['nama'];
    $prodi = $POST['prodi'];
    $jk = $POST['jk'];
    $telepon = $POST['telepon'];
    $alamat = $POST['alamat'];
    $email = $POST['email'];
    $foto = $POST['foto'];

    $query = "INSERT INTO mahasiswa
    (nama, prodi, jk, telepon, alamat, email, foto)
    VALUES
    ('$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


// fungsi mengubah data mahasiswa
function update_mahasiswa($POST)
{
    global $db;

    $nama        = strip_tags($POST['nama']);
    $prodi       = strip_tags($POST['prodi']);
    $jk          = strip_tags($POST['jk']);
    $telepon     = strip_tags($POST['telepon']);
    $alamat      = strip_tags($POST['alamat']);
    $email       = strip_tags($POST['email']);
    $foto        = strip_tags($POST['fotoLama']);

    // check upload foto baru atau tidak
    if ($_FILES['foto']['error'] == 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload_file();
    }

    // query ubah data (pastikan tanpa tanda petik di nama tabel barang)
    $query = "UPDATE mahasiswa SET nama = '$nama', $prodi'$prodi', jk = '$jk', telepon =
    '$telepon', alamat = '$alamat', email = '$email', foto = '$foto' WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data mahasiswa
function delete_mahasiswa($id_mahasiswa)
{
    global $db;

    // ambil  foto sesuai data yang dipilih
    $foto = select("SELECT * FROM mahasiswa WHERE id_mahasiswa =$id_mahasiswa")[0];
    unlink("assets/img/". $foto['foto']);

    // query hapus data mahasiswa
    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


// fungsi tambah akun
function create_akun($POST)
{
    global $db;

    $nama        = strip_tags($POST['nama']);
    $username    = strip_tags($POST['username']);
    $email       = strip_tags($POST['email']);
    $password    = strip_tags($POST['password']);
    $level       = strip_tags($POST['level']);

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);
  
    // query tambah data
    $query = "INSERT INTO akun VALUES(null, '$nama' , '$username' , '$email' , '$password' , '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data akun
function delete_akun($id_akun)
{
    global $db;

    // query hapus data akun
    $query = "DELETE FROM akun WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


// fungsi ubah akun
function update_akun($POST)
{
    global $db;

    $nama        = strip_tags($POST['nama']);
    $username    = strip_tags($POST['username']);
    $email       = strip_tags($POST['email']);
    $password    = strip_tags($POST['password']);
    $level       = strip_tags($POST['level']);

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);
  
    // query tambah data
    $query = "INSERT INTO akun VALUES(null, '$nama' , '$username' , '$email' , '$password' , '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


