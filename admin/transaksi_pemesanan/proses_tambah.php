<?php
session_start();

if (!isset($_SESSION['login']) || ($_SESSION['level'] ?? '') !== 'crew') {
    header("Location: data_pemesanan.php");
    exit;
}

include "../../config/koneksi.php";

$tanggal = $_POST['tanggal'] ?? '';
$id_bahan = (int) ($_POST['id_bahan'] ?? 0);
$jumlah = (int) ($_POST['jumlah'] ?? 0);
$keterangan = trim($_POST['keterangan'] ?? '');
$pengaju = $_SESSION['nama'];

if ($tanggal === '' || $id_bahan <= 0 || $jumlah <= 0) {
    header("Location: tambah_pemesanan.php?pesan=data_tidak_lengkap");
    exit;
}

$stmt = mysqli_prepare($koneksi, "
    INSERT INTO transaksi_pemesanan (tanggal, id_bahan, jumlah, keterangan, pengaju, status)
    VALUES (?, ?, ?, ?, ?, 'Menunggu')
");
mysqli_stmt_bind_param($stmt, "siiss", $tanggal, $id_bahan, $jumlah, $keterangan, $pengaju);
mysqli_stmt_execute($stmt);

header("Location: data_pemesanan.php?pesan=pengajuan_terkirim");
exit;
?>
