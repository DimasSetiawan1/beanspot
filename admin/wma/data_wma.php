<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";
include "../../template/header.php";
?>

<div class="wrapper">

<?php include "../../template/sidebar.php"; ?>

<div class="content">

<div class="navbar-custom d-flex justify-content-between align-items-center">

<div>

<h2>Perhitungan WMA</h2>

<small>Weighted Moving Average Bahan Baku Beanspot</small>

</div>

<div>

<a href="proses_wma.php"
class="btn btn-success">

<i class="fa fa-calculator"></i>

Hitung Semua WMA

</a>

</div>

</div>

<div class="container-dashboard">

<div class="card-dashboard">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Kode</th>

<th>Nama Bahan</th>

<th>Stok Saat Ini</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$data=mysqli_query($conn,"
SELECT *
FROM bahan_baku
ORDER BY nama_bahan ASC
");

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['kode_bahan']; ?></td>

<td><?= $d['nama_bahan']; ?></td>

<td><?= $d['stok']; ?> <?= $d['satuan']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include "../../template/footer.php"; ?>