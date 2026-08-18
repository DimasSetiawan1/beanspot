<?php

include '../../config/koneksi.php';


$data=mysqli_query($koneksi,"

SELECT 

hasil_topsis.*,

bahan_baku.nama_bahan,

bahan_baku.kode_bahan


FROM hasil_topsis


JOIN bahan_baku

ON hasil_topsis.id_bahan=bahan_baku.id


ORDER BY hasil_topsis.ranking ASC


");

?>


<?php include '../../template/header.php'; ?>
<?php include '../../template/sidebar.php'; ?>


<div class="container mt-4">


<div class="card">


<h3>
Hasil Ranking TOPSIS
</h3>


<p>
Prioritas pemesanan bahan baku berdasarkan integrasi 
WMA dan TOPSIS.
</p>



<table class="table table-bordered">


<tr>

<th>No</th>
<th>Kode Bahan</th>
<th>Nama Bahan</th>
<th>Nilai Preferensi</th>
<th>Ranking</th>

</tr>



<?php


$no=1;


while($row=mysqli_fetch_assoc($data)){


?>


<tr>


<td>
<?= $no++; ?>
</td>


<td>
<?= $row['kode_bahan']; ?>
</td>


<td>
<?= $row['nama_bahan']; ?>
</td>


<td>
<?= number_format($row['nilai_preferensi'],4); ?>
</td>


<td>

<?php

if($row['ranking']==1){

echo "<span class='badge bg-danger'>Prioritas Utama</span>";

}

else{

echo "Prioritas ".$row['ranking'];

}

?>

</td>


</tr>



<?php } ?>


</table>



</div>


</div>



<?php include '../../template/footer.php'; ?>