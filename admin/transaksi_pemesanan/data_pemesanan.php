<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}
include "../../config/koneksi.php";
include "../../template/header.php";
?>

<div class="wrapper">

<?php include "../../template/sidebar.php"; ?>

<div class="content">

<div class="navbar-custom d-flex justify-content-between">

<div>
<h3>Pengajuan Pemesanan Bahan Baku</h3>
<small class="text-secondary">Pengajuan kasir dikirim ke COS untuk dikonfirmasi.</small>
</div>

<?php if (($_SESSION['level'] ?? '') === 'crew') { ?>
<a href="tambah_pemesanan.php" class="btn btn-success">
<i class="fa fa-plus"></i> Ajukan Pesanan
</a>
<?php } ?>

</div>

<div class="container-dashboard">

<div class="card-dashboard">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Bahan</th>

<th>Jumlah</th>

<th>Pengaju</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$query=mysqli_query($conn,"
SELECT transaksi_pemesanan.*, bahan_baku.nama_bahan
FROM transaksi_pemesanan
JOIN bahan_baku
ON transaksi_pemesanan.id_bahan=bahan_baku.id
ORDER BY transaksi_pemesanan.id DESC");

while($d=mysqli_fetch_array($query)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['tanggal'] ?></td>

<td><?= $d['nama_bahan'] ?></td>

<td><?= $d['jumlah'] ?></td>

<td><?= htmlspecialchars($d['pengaju'] ?: 'Kasir') ?></td>

<td>
<?php if ($d['status'] === 'Disetujui') { ?>
    <span class="badge bg-success">Disetujui COS</span>
<?php } else { ?>
    <span class="badge bg-warning text-dark">Menunggu Persetujuan COS</span>
<?php } ?>
</td>

<td>

<?php if (($_SESSION['level'] ?? '') === 'cos' && $d['status'] === 'Menunggu') { ?>
<a href="persetujuan_pemesanan.php" class="btn btn-primary btn-sm">
<i class="fa fa-bell"></i> Periksa
</a>
<?php } else { ?>
<span class="text-secondary small">Tidak ada aksi</span>
<?php } ?>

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
