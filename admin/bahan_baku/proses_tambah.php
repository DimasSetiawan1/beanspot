<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

// Ambil data dari form
$kode_bahan   = mysqli_real_escape_string($koneksi, $_POST['kode_bahan']);
$nama_bahan   = mysqli_real_escape_string($koneksi, $_POST['nama_bahan']);
$stok         = (int) $_POST['stok'];
$satuan       = mysqli_real_escape_string($koneksi, $_POST['satuan']);
$stok_minimum = (int) $_POST['stok_minimum'];

// Cek apakah kode bahan sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM bahan_baku WHERE kode_bahan='$kode_bahan'");

if (mysqli_num_rows($cek) > 0) {

    echo "<script>
            alert('Kode bahan sudah digunakan!');
            window.location='tambah_bahan.php';
          </script>";
    exit;
}

// Simpan ke database
$query = mysqli_query($koneksi, "
INSERT INTO bahan_baku
(
    kode_bahan,
    nama_bahan,
    stok,
    satuan,
    stok_minimum
)
VALUES
(
    '$kode_bahan',
    '$nama_bahan',
    '$stok',
    '$satuan',
    '$stok_minimum'
)
");

if ($query) {

    echo "<script>
            alert('Data bahan baku berhasil ditambahkan');
            window.location='data_bahan_baku.php';
          </script>";

} else {

    echo "<script>
            alert('Data gagal disimpan');
            history.back();
          </script>";

}
?>