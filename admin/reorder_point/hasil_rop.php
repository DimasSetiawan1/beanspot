<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";


$data = mysqli_query($koneksi,"
SELECT 
b.kode_bahan,
b.nama_bahan,
r.forecast,
r.lead_time,
r.stok_minimum,
r.nilai_rop,
r.status

FROM hasil_rop r

JOIN bahan_baku b
ON r.id_bahan=b.id

ORDER BY r.nilai_rop DESC

");


?>

<!DOCTYPE html>
<html>
<head>

<title>Reorder Point</title>

<link rel="stylesheet" href="../../assets/css/style.css">

</head>

<body>


<div class="container">

<h2>Reorder Point Bahan Baku Beanspot</h2>

<table border="1" cellpadding="10" cellspacing="0">

<tr>

<th>No</th>
<th>Kode Bahan</th>
<th>Nama Bahan</th>
<th>Forecast WMA</th>
<th>Lead Time</th>
<th>Stok Minimum</th>
<th>Nilai ROP</th>
<th>Status</th>

</tr>


<?php

$no=1;

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['kode_bahan']; ?></td>

<td><?= $d['nama_bahan']; ?></td>

<td><?= $d['forecast']; ?></td>

<td><?= $d['lead_time']; ?> Hari</td>

<td><?= $d['stok_minimum']; ?></td>

<td><?= $d['nilai_rop']; ?></td>

<td><?= $d['status']; ?></td>


</tr>


<?php } ?>


</table>


</div>


</body>
</html>