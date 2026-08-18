<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";


?>

<!DOCTYPE html>
<html>

<head>

<title>Laporan Beanspot</title>


<style>

body{

font-family:Arial;
background:#F5F1EA;

}


.container{

margin:30px;

}


h2{

color:#6F4E37;

}


.card{

background:white;

padding:20px;

margin-bottom:20px;

border-radius:10px;

box-shadow:0 3px 8px rgba(0,0,0,.1);

}


a{

text-decoration:none;

background:#6F4E37;

color:white;

padding:12px 20px;

border-radius:5px;

display:inline-block;

margin-top:10px;

}


</style>

</head>


<body>


<div class="container">


<h2>
📄 Laporan Sistem Inventory Beanspot
</h2>



<div class="card">

<h3>📦 Laporan Data Bahan Baku</h3>

<p>
Menampilkan seluruh data bahan baku kopi Beanspot.
</p>

<a href="laporan_bahan_baku.php">
Lihat Laporan
</a>

</div>




<div class="card">

<h3>📈 Laporan WMA</h3>

<p>
Menampilkan hasil forecasting pemakaian bahan baku.
</p>

<a href="laporan_wma.php">
Lihat Laporan
</a>

</div>




<div class="card">

<h3>⭐ Laporan TOPSIS</h3>

<p>
Menampilkan prioritas pemesanan bahan baku.
</p>

<a href="laporan_topsis.php">
Lihat Laporan
</a>

</div>




<div class="card">

<h3>🔄 Laporan Reorder Point</h3>

<p>
Menampilkan hasil titik pemesanan kembali bahan baku.
</p>

<a href="laporan_rop.php">
Lihat Laporan
</a>

</div>



</div>


</body>

</html>
