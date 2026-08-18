<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT * FROM bahan_baku 
    ORDER BY id ASC
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan Data Bahan Baku</title>

<style>

body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#F5F1EA;
}

.container{

    margin:30px auto;
    width:90%;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);

}

h2{

    text-align:center;
    color:#6F4E37;

}


.header{

    display:flex;
    justify-content:space-between;
    margin-bottom:20px;

}


button{

    background:#6F4E37;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;

}


table{

    width:100%;
    border-collapse:collapse;

}


table th{

    background:#6F4E37;
    color:white;
    padding:12px;

}


table td{

    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;

}


table tr:hover{

    background:#F5E6D3;

}


.aman{

    color:green;
    font-weight:bold;

}


.kurang{

    color:red;
    font-weight:bold;

}


@media print{

button{
    display:none;
}

}


</style>

</head>


<body>


<div class="container">


<div class="header">

<h2>
📦 Laporan Data Bahan Baku Beanspot
</h2>


<button onclick="window.print()">
🖨 Cetak
</button>


</div>



<table>


<tr>

<th>No</th>
<th>Kode Bahan</th>
<th>Nama Bahan</th>
<th>Stok</th>
<th>Satuan</th>
<th>Stok Minimum</th>
<th>Status</th>

</tr>



<?php

$no=1;

while($data=mysqli_fetch_assoc($query)){


if($data['stok'] <= $data['stok_minimum']){

$status="<span class='kurang'>Stok Menipis</span>";

}else{

$status="<span class='aman'>Aman</span>";

}


?>


<tr>

<td><?= $no++; ?></td>

<td>
<?= $data['kode_bahan']; ?>
</td>


<td>
<?= $data['nama_bahan']; ?>
</td>


<td>
<?= $data['stok']; ?>
</td>


<td>
<?= $data['satuan']; ?>
</td>


<td>
<?= $data['stok_minimum']; ?>
</td>


<td>
<?= $status; ?>
</td>


</tr>


<?php } ?>


</table>


</div>


</body>
</html>
