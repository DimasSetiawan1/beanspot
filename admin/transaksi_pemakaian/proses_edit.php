<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$id      = $_POST['id'];
$id_bahan = $_POST['id_bahan'];
$jumlah  = $_POST['jumlah'];
$tanggal = $_POST['tanggal'];

// Ambil data lama
$lama = mysqli_query($koneksi, "SELECT * FROM transaksi_pemakaian WHERE id='$id'");
$dataLama = mysqli_fetch_assoc($lama);

// Kembalikan stok lama
mysqli_query($koneksi, "
UPDATE bahan_baku
SET stok = stok + ".$dataLama['jumlah']."
WHERE id='".$dataLama['id_bahan']."'
");

// Kurangi stok baru
mysqli_query($koneksi, "
UPDATE bahan_baku
SET stok = stok - $jumlah
WHERE id='$id_bahan'
");

// Update transaksi
$query = mysqli_query($koneksi, "
UPDATE transaksi_pemakaian SET
id_bahan='$id_bahan',
jumlah='$jumlah',
tanggal='$tanggal'
WHERE id='$id'
");

if($query){

    echo "
    <script>
        alert('Data pemakaian berhasil diubah');
        window.location='data_pemakaian.php';
    </script>";

}else{

    echo "
    <script>
        alert('Data gagal diubah');
        history.back();
    </script>";

}
?>