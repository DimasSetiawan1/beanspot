<?php

include "../../config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"
UPDATE transaksi_pemesanan
SET status='Disetujui'
WHERE id='$id'
");

header("Location:data_pemesanan.php");