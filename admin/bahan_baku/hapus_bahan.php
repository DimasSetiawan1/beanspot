<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$id = $_GET['id'];

// Cek apakah bahan baku masih digunakan pada tabel pemakaian
$cek = mysqli_query($koneksi, "
SELECT *
FROM pemakaian
WHERE id_bahan='$id'
");

if(mysqli_num_rows($cek) > 0){

    echo "<script>

    alert('Data tidak bisa dihapus karena masih digunakan pada transaksi pemakaian.');

    window.location='data_bahan_baku.php';

    </script>";

    exit;

}

// Hapus data bahan baku
$hapus = mysqli_query($koneksi,"
DELETE FROM bahan_baku
WHERE id='$id'
");

if($hapus){

    echo "<script>

    alert('Data berhasil dihapus');

    window.location='data_bahan_baku.php';

    </script>";

}else{

    echo "<script>

    alert('Data gagal dihapus');

    window.location='data_bahan_baku.php';

    </script>";

}
?>