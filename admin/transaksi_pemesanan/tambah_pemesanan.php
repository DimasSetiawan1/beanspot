<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

if (($_SESSION['level'] ?? '') !== 'crew') {
    header("Location: data_pemesanan.php");
    exit;
}

include "../../config/koneksi.php";
include "../../template/header.php";
?>

<div class="wrapper">

<?php include "../../template/sidebar.php"; ?>

<div class="content">

<div class="navbar-custom">
    <h3>Tambah Pengajuan Bahan Baku</h3>
    <small class="text-secondary">
        Pengajuan ini akan dikirim ke COS untuk disetujui.
    </small>
</div>

<div class="container-dashboard">

<div class="card-dashboard">

<form action="proses_tambah.php" method="POST">

<div class="mb-3">
<label>Tanggal</label>
<input type="date"
name="tanggal"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Nama Bahan</label>

<select name="id_bahan"
class="form-control"
required>

<option value="">-- Pilih Bahan --</option>

<?php

$data=mysqli_query($conn,"SELECT * FROM bahan_baku ORDER BY nama_bahan ASC");

while($b=mysqli_fetch_array($data)){

?>

<option value="<?= $b['id']; ?>">

<?= $b['nama_bahan']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input type="number"
name="jumlah"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Keterangan</label>

<textarea
name="keterangan"
class="form-control"
rows="3"></textarea>

</div>

<button type="submit"
class="btn btn-success">

<i class="fa fa-save"></i>

Simpan

</button>

<a href="data_pemesanan.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

<?php include "../../template/footer.php"; ?>
