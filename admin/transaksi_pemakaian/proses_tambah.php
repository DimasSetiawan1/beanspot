<?php

include "../../config/koneksi.php";

$id_bahan=$_POST['id_bahan'];
$jumlah=$_POST['jumlah'];
$tanggal=$_POST['tanggal'];

mysqli_query($conn,"
INSERT INTO transaksi_pemakaian
(id_bahan,jumlah,tanggal)
VALUES
('$id_bahan','$jumlah','$tanggal')
");

mysqli_query($conn,"
UPDATE bahan_baku
SET stok = stok - '$jumlah'
WHERE id='$id_bahan'
");

header("Location:data_pemakaian.php");
exit;

?>