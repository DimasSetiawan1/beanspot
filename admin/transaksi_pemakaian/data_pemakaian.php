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

<h3>Transaksi Pemakaian</h3>

<small class="text-secondary">
Data Pemakaian Bahan Baku
</small>

</div>

<div>

<a href="tambah_pemakaian.php" class="btn btn-success">

<i class="fa fa-plus"></i>

Tambah Pemakaian

</a>

</div>

</div>

<div class="container-dashboard">

<div class="card-dashboard">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th width="60">No</th>

<th>Tanggal</th>

<th>Nama Bahan</th>

<th>Jumlah</th>

<th width="170">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$data=mysqli_query($koneksi,"
SELECT
transaksi_pemakaian.id,
transaksi_pemakaian.tanggal,
transaksi_pemakaian.jumlah,
bahan_baku.nama_bahan

FROM transaksi_pemakaian

INNER JOIN bahan_baku

ON transaksi_pemakaian.id_bahan=bahan_baku.id

ORDER BY transaksi_pemakaian.id DESC
");

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['tanggal']; ?></td>

<td><?= $d['nama_bahan']; ?></td>

<td><?= $d['jumlah']; ?></td>

<td>

<a href="edit_pemakaian.php?id=<?= $d['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fa fa-edit"></i>

Edit

</a>

<a href="hapus_pemakaian.php?id=<?= $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data?')">

<i class="fa fa-trash"></i>

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include "../../template/footer.php"; ?>