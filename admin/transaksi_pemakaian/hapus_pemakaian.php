<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$id = $_GET['id'];

// Ambil data transaksi yang akan dihapus
$query = mysqli_query($koneksi, "
SELECT * 
FROM transaksi_pemakaian
WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);

if($data){

    // Kembalikan stok bahan baku
    mysqli_query($koneksi, "
    UPDATE bahan_baku
    SET stok = stok + ".$data['jumlah']."
    WHERE id='".$data['id_bahan']."'
    ");

    // Hapus transaksi
    mysqli_query($koneksi, "
    DELETE FROM transaksi_pemakaian
    WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data pemakaian berhasil dihapus');
        window.location='data_pemakaian.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Data tidak ditemukan');
        window.location='data_pemakaian.php';
    </script>
    ";

}
?>