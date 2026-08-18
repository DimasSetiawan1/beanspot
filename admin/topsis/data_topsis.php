<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";


$data = mysqli_query($koneksi,"
    SELECT 
        hasil_wma.id_bahan,
        bahan_baku.kode_bahan,
        bahan_baku.nama_bahan,
        hasil_wma.forecast,
        bahan_baku.stok,
        bahan_baku.stok_minimum,
        bahan_baku.lead_time
    FROM hasil_wma
    INNER JOIN bahan_baku
    ON hasil_wma.id_bahan = bahan_baku.id
    ORDER BY hasil_wma.id ASC
");

?>


<!DOCTYPE html>
<html>
<head>

<title>Data TOPSIS</title>


<style>

*{
    box-sizing:border-box;
}


body{

    margin:0;
    font-family:'Segoe UI', Arial, sans-serif;
    background:#f8f3ef;

}


/* AREA UTAMA */

.content{

    padding:30px;

}


/* CARD */

.card{

    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);

}


/* JUDUL */

.card h2{

    color:#6b3e26;
    margin-bottom:5px;

}


.card p{

    color:#777;

}


/* TABEL */

.table-responsive{

    overflow-x:auto;

}


table{

    width:100%;
    border-collapse:collapse;
    margin-top:20px;

}


thead th{

    background:#6b3e26;
    color:white;
    padding:12px;
    text-align:center;

}


tbody td{

    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;

}


tbody tr:hover{

    background:#f5ebe4;

}



/* BUTTON */

.btn-hitung{

    margin-top:20px;
    background:#6b3e26;
    color:white;
    padding:12px 25px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;

}


.btn-hitung:hover{

    background:#4e2b1b;

}


</style>


</head>


<body>


<div class="content">


<div class="card">


<h2>Data Perhitungan TOPSIS</h2>

<p>
Penentuan prioritas bahan baku berdasarkan hasil Forecast WMA
</p>



<div class="table-responsive">


<table>


<thead>

<tr>

<th>No</th>
<th>Kode Bahan</th>
<th>Nama Bahan</th>
<th>Forecast WMA</th>
<th>Stok Saat Ini</th>
<th>Stok Minimum</th>
<th>Lead Time</th>

</tr>

</thead>


<tbody>


<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){


?>


<tr>

<td><?= $no++; ?></td>

<td><?= $row['kode_bahan']; ?></td>

<td><?= $row['nama_bahan']; ?></td>

<td><?= number_format($row['forecast'],2); ?></td>

<td><?= $row['stok']; ?></td>

<td><?= $row['stok_minimum']; ?></td>

<td><?= $row['lead_time']; ?> Hari</td>


</tr>


<?php

}

?>


</tbody>


</table>


</div>



<form action="proses_topsis.php" method="POST">


<button class="btn-hitung">

Hitung TOPSIS

</button>


</form>


</div>


</div>


</body>
</html>