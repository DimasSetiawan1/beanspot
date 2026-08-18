<?php

include '../../config/koneksi.php';


$id_bahan=$_POST['id_bahan'];

$c1=$_POST['c1'];

$c2=$_POST['c2'];

$c3=$_POST['c3'];

$c4=$_POST['c4'];



$simpan=mysqli_query($koneksi,"

INSERT INTO nilai_topsis

(id_bahan,c1,c2,c3,c4)

VALUES

('$id_bahan','$c1','$c2','$c3','$c4')

");



if($simpan){


echo "

<script>

alert('Nilai TOPSIS berhasil disimpan');

window.location='data_topsis.php';

</script>

";


}else{


echo mysqli_error($koneksi);


}


?>