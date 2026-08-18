<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

// Ambil data dari form
$id             = $_POST['id'];
$kode_bahan     = mysqli_real_escape_string($koneksi, $_POST['kode_bahan']);
$nama_bahan     = mysqli_real_escape_string($koneksi, $_POST['nama_bahan']);
$satuan         = mysqli_real_escape_string($koneksi, $_POST['satuan']);
$stok           = (int) $_POST['stok'];
$stok_minimum   = (int) $_POST['stok_minimum'];

// Update data
$query = mysqli_query($koneksi, "
    UPDATE bahan_baku SET
        kode_bahan='$kode_bahan',
        nama_bahan='$nama_bahan',
        satuan='$satuan',
        stok='$stok',
        stok_minimum='$stok_minimum'
    WHERE id='$id'
");

if ($query) {

    echo "<script>
            alert('Data bahan baku berhasil diperbarui');
            window.location='data_bahan_baku.php';
          </script>";

} else {

    echo "<script>
            alert('Gagal memperbarui data');
            history.back();
          </script>";

}
?>