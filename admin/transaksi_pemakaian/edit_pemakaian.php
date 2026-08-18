<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";
include "../../template/header.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi,"
SELECT *
FROM transaksi_pemakaian
WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<div class="wrapper">

<?php include "../../template/sidebar.php"; ?>

<div class="content">

<div class="navbar-custom">

<h3>Edit Pemakaian</h3>

<small>Edit Data Pemakaian Bahan Baku</small>

</div>

<div class="container-dashboard">

<div class="card-dashboard">

<form action="proses_edit.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">

<label>Jumlah Pemakaian</label>

<input
type="number"
name="jumlah"
class="form-control"
value="<?= $data['jumlah']; ?>"
required>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="<?= $data['tanggal']; ?>"
required>

</div>

<button class="btn btn-success">

Simpan Perubahan

</button>

<a href="data_pemakaian.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

<?php include "../../template/footer.php"; ?>