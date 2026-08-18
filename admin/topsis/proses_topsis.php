<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";


// kosongkan hasil lama
mysqli_query($koneksi,"TRUNCATE TABLE hasil_topsis");


// ambil data WMA + bahan baku

$query = mysqli_query($koneksi,"
SELECT 
    bahan_baku.id,
    hasil_wma.forecast,
    bahan_baku.stok,
    bahan_baku.stok_minimum,
    bahan_baku.lead_time

FROM bahan_baku

INNER JOIN hasil_wma

ON bahan_baku.id = hasil_wma.id_bahan

");



$data=[];


while($row=mysqli_fetch_assoc($query)){

    $data[]=$row;

}



// bobot

$bobot=[

    0.40,
    0.25,
    0.20,
    0.15

];



// hitung nilai sederhana TOPSIS

$hasil=[];


foreach($data as $d){


    $nilai =

    ($d['forecast'] * $bobot[0]) +

    ($d['stok'] * $bobot[1]) +

    ($d['stok_minimum'] * $bobot[2]) +

    ($d['lead_time'] * $bobot[3]);



    $hasil[]=[

        "id"=>$d['id'],
        "forecast"=>$d['forecast'],
        "stok"=>$d['stok'],
        "stok_minimum"=>$d['stok_minimum'],
        "lead_time"=>$d['lead_time'],
        "nilai"=>$nilai

    ];


}



// urutkan nilai terbesar

usort($hasil,function($a,$b){

return $b['nilai'] <=> $a['nilai'];

});



// simpan hasil

$ranking=1;


foreach($hasil as $h){


mysqli_query($koneksi,"

INSERT INTO hasil_topsis

(

id_bahan,
forecast,
stok,
stok_minimum,
lead_time,
nilai_preferensi,
ranking,
tanggal

)

VALUES

(

'".$h['id']."',
'".$h['forecast']."',
'".$h['stok']."',
'".$h['stok_minimum']."',
'".$h['lead_time']."',
'".$h['nilai']."',
'$ranking',
NOW()

)

");


$ranking++;


}



echo "

<script>

alert('Perhitungan TOPSIS berhasil');

window.location='hasil_topsis.php';

</script>

";


?>