<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";


// Hapus hasil WMA lama
mysqli_query($koneksi, "TRUNCATE TABLE hasil_wma");


// Ambil data bahan baku
$bahan = mysqli_query($koneksi,"
    SELECT * FROM bahan_baku
    ORDER BY id ASC
");


// Perulangan semua bahan
while($b = mysqli_fetch_assoc($bahan)){

    $id_bahan = $b['id'];


    // September 2025
    $q_sep = mysqli_query($koneksi,"
        SELECT SUM(jumlah) AS total
        FROM transaksi_pemakaian
        WHERE id_bahan='$id_bahan'
        AND MONTH(tanggal)=9
        AND YEAR(tanggal)=2025
    ");

    $sep_data = mysqli_fetch_assoc($q_sep);
    $sep = $sep_data['total'] ?? 0;



    // Oktober 2025
    $q_okt = mysqli_query($koneksi,"
        SELECT SUM(jumlah) AS total
        FROM transaksi_pemakaian
        WHERE id_bahan='$id_bahan'
        AND MONTH(tanggal)=10
        AND YEAR(tanggal)=2025
    ");

    $okt_data = mysqli_fetch_assoc($q_okt);
    $okt = $okt_data['total'] ?? 0;



    // November 2025
    $q_nov = mysqli_query($koneksi,"
        SELECT SUM(jumlah) AS total
        FROM transaksi_pemakaian
        WHERE id_bahan='$id_bahan'
        AND MONTH(tanggal)=11
        AND YEAR(tanggal)=2025
    ");

    $nov_data = mysqli_fetch_assoc($q_nov);
    $nov = $nov_data['total'] ?? 0;



    // Desember 2025
    $q_des = mysqli_query($koneksi,"
        SELECT SUM(jumlah) AS total
        FROM transaksi_pemakaian
        WHERE id_bahan='$id_bahan'
        AND MONTH(tanggal)=12
        AND YEAR(tanggal)=2025
    ");

    $des_data = mysqli_fetch_assoc($q_des);
    $des = $des_data['total'] ?? 0;



    // Rumus WMA
    // Bobot: Sep=1 Okt=2 Nov=3 Des=4

    $forecast = (
        ($sep * 1) +
        ($okt * 2) +
        ($nov * 3) +
        ($des * 4)
    ) / 10;



    // Simpan hasil WMA

    mysqli_query($koneksi,"
        INSERT INTO hasil_wma
        (
            id_bahan,
            tanggal,
            sep,
            okt,
            nov,
            des,
            forecast
        )

        VALUES
        (
            '$id_bahan',
            NOW(),
            '$sep',
            '$okt',
            '$nov',
            '$des',
            '$forecast'
        )
    ");

}


echo "
<script>
alert('Perhitungan WMA berhasil.');
window.location='hasil_wma.php';
</script>
";

?>