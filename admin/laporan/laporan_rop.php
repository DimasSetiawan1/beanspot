<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";


// ==========================
// AMBIL DATA ROP
// ==========================

$query = mysqli_query($koneksi, "

SELECT

h.id,
h.id_bahan,
h.forecast,
h.lead_time,
h.safety_stock,
h.reorder_point,

b.kode_bahan,
b.nama_bahan,
b.stok,
b.stok_minimum


FROM hasil_rop h

LEFT JOIN bahan_baku b

ON h.id_bahan = b.id


ORDER BY h.reorder_point DESC


");


?>


<!DOCTYPE html>
<html>
<head>

<title>Laporan Reorder Point</title>


<style>


body{

margin:0;
font-family:Arial, Helvetica, sans-serif;
background:#F5F1EA;

}


.container{

margin-left:250px;
padding:30px;

}



.card{

background:white;
padding:25px;
border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.15);

}



h2{

color:#6F4E37;

}



table{

width:100%;
border-collapse:collapse;

}



th{

background:#6F4E37;
color:white;
padding:12px;

}



td{

padding:10px;
border-bottom:1px solid #ddd;
text-align:center;

}



.status{

padding:6px 12px;
border-radius:15px;
background:#8B5E3C;
color:white;
font-size:13px;

}



.aman{

background:#4CAF50;

}


button{

background:#6F4E37;
color:white;
border:none;
padding:10px 20px;
border-radius:10px;
cursor:pointer;

}



</style>


</head>


<body>


<?php include "../../template/sidebar.php"; ?>



<div class="container">


<div class="card">


<h2>
📄 Laporan Reorder Point
</h2>


<p>
Prioritas pemesanan bahan baku berdasarkan hasil integrasi WMA dan Reorder Point.
</p>



<button onclick="window.print()">
🖨 Cetak
</button>


<br><br>



<table>


<tr>

<th>No</th>
<th>Kode Bahan</th>
<th>Nama Bahan</th>
<th>Forecast WMA</th>
<th>Stok Saat Ini</th>
<th>Safety Stock</th>
<th>Lead Time</th>
<th>ROP</th>
<th>Status</th>


</tr>



<?php


$no=1;


while($data=mysqli_fetch_assoc($query)){


$stok = $data['stok'] ?? 0;

$safety = $data['safety_stock'] ?? 0;

$rop = $data['reorder_point'] ?? 0;



?>


<tr>


<td>
<?= $no++; ?>
</td>



<td>
<?= $data['kode_bahan']; ?>
</td>



<td>
<?= $data['nama_bahan']; ?>
</td>



<td>
<?= number_format($data['forecast'],2); ?>
</td>



<td>
<?= $stok; ?>
</td>



<td>
<?= $safety; ?>
</td>



<td>
<?= $data['lead_time']; ?> Hari
</td>



<td>
<?= number_format($rop,2); ?>
</td>



<td>


<?php


if($stok <= $rop){


echo "

<span class='status'>
Pesan Sekarang
</span>


";


}else{


echo "

<span class='status aman'>
Aman
</span>


";


}



?>


</td>


</tr>



<?php

}

?>


</table>


</div>


</div>


</body>

</html>