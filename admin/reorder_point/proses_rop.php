<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";


// hapus hasil lama
mysqli_query($koneksi,"TRUNCATE TABLE hasil_rop");


// ambil data bahan + hasil WMA
$data = mysqli_query($koneksi,"
SELECT 
b.id,
b.nama_bahan,
b.stok,
b.stok_minimum,
b.lead_time,
w.forecast

FROM bahan_baku b

INNER JOIN hasil_wma w
ON b.id = w.id_bahan

ORDER BY b.id ASC
");


while($d = mysqli_fetch_assoc($data)){


    $forecast = $d['forecast'];
    $lead_time = $d['lead_time'];
    $stok_minimum = $d['stok_minimum'];
    $stok = $d['stok'];


    // rumus reorder point
    $rop = ($forecast * $lead_time) + $stok_minimum;


    if($stok <= $rop){

        $status = "Perlu Pemesanan";

    }else{

        $status = "Stok Aman";

    }


    mysqli_query($koneksi,"
    INSERT INTO hasil_rop
    (
        id_bahan,
        forecast,
        lead_time,
        stok_minimum,
        nilai_rop,
        status,
        tanggal
    )

    VALUES

    (
        '".$d['id']."',
        '$forecast',
        '$lead_time',
        '$stok_minimum',
        '$rop',
        '$status',
        CURDATE()
    )

    ");

}


echo "
<script>
alert('Perhitungan Reorder Point berhasil');
window.location='hasil_rop.php';
</script>
";

?>