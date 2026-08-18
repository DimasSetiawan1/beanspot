<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$data = mysqli_query($koneksi, "
    SELECT 
        hasil_wma.*,
        bahan_baku.kode_bahan,
        bahan_baku.nama_bahan
    FROM hasil_wma
    JOIN bahan_baku 
    ON hasil_wma.id_bahan = bahan_baku.id
    ORDER BY hasil_wma.id ASC
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Perhitungan WMA</title>

    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f8f3ef;
        }

        .container{
            margin:30px;
            background:white;
            padding:20px;
            border-radius:10px;
        }

        h2{
            color:#6b3e26;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table th{
            background:#6b3e26;
            color:white;
            padding:10px;
        }

        table td{
            padding:8px;
            border:1px solid #ddd;
            text-align:center;
        }

        .judul{
            font-size:18px;
            margin-bottom:10px;
        }

    </style>

</head>

<body>


<div class="container">

<h2>Hasil Perhitungan WMA</h2>

<div class="judul">
Forecast Pemakaian Bahan Baku Januari 2026
</div>


<table>

<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Nama Bahan</th>
    <th>September</th>
    <th>Oktober</th>
    <th>November</th>
    <th>Desember</th>
    <th>Forecast Januari</th>
</tr>


<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td>
<?= $row['kode_bahan']; ?>
</td>

<td>
<?= $row['nama_bahan']; ?>
</td>

<td>
<?= $row['sep']; ?>
</td>

<td>
<?= $row['okt']; ?>
</td>

<td>
<?= $row['nov']; ?>
</td>

<td>
<?= $row['des']; ?>
</td>

<td>
<?= number_format($row['forecast'],2); ?>
</td>

</tr>


<?php } ?>


</table>

</div>


</body>
</html>