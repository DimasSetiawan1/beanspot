<?php
session_start();

if (!isset($_SESSION['login']) || ($_SESSION['level'] ?? '') !== 'cos') {
    header("Location: data_pemesanan.php");
    exit;
}

include "../../config/koneksi.php";

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "UPDATE transaksi_pemesanan SET status = 'Disetujui' WHERE id = ? AND status = 'Menunggu'");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: persetujuan_pemesanan.php?pesan=disetujui");
exit;
?>
