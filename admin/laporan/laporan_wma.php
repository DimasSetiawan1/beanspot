<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT h.sep, h.okt, h.nov, h.des, h.forecast, b.kode_bahan, b.nama_bahan, b.satuan
    FROM hasil_wma h
    INNER JOIN bahan_baku b ON h.id_bahan = b.id
    ORDER BY b.nama_bahan ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan WMA - Beanspot</title>
    <style>
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: #F5F1EA; color: #3d2b1f; }
        .container { width: 90%; margin: 30px auto; background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,.15); }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 20px; }
        h2 { margin: 0; color: #6F4E37; } .subtitle { margin: 8px 0 0; color: #705d50; }
        .btn { background: #6F4E37; color: #fff; border: 0; padding: 10px 18px; border-radius: 8px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #6F4E37; color: #fff; padding: 12px 8px; } td { padding: 10px 8px; border-bottom: 1px solid #ddd; text-align: center; }
        tr:hover { background: #F5E6D3; } .empty { text-align: center; padding: 25px; color: #705d50; }
        @media print { .btn { display: none; } .container { width: auto; margin: 0; box-shadow: none; } }
        @media (max-width: 750px) { .header { align-items: flex-start; flex-direction: column; } .container { width: auto; margin: 15px; padding: 15px; overflow-x: auto; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h2>📈 Laporan Hasil WMA</h2>
                <p class="subtitle">Forecast pemakaian bahan baku dengan metode Weighted Moving Average.</p>
            </div>
            <button class="btn" onclick="window.print()">🖨 Cetak</button>
        </div>
        <?php if (mysqli_num_rows($query) > 0) { ?>
            <table>
                <thead><tr><th>No</th><th>Kode</th><th>Nama Bahan</th><th>September</th><th>Oktober</th><th>November</th><th>Desember</th><th>Forecast</th></tr></thead>
                <tbody>
                <?php $no = 1; while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['kode_bahan']); ?></td>
                        <td><?= htmlspecialchars($data['nama_bahan']); ?></td>
                        <td><?= (int)$data['sep']; ?></td><td><?= (int)$data['okt']; ?></td><td><?= (int)$data['nov']; ?></td><td><?= (int)$data['des']; ?></td>
                        <td><?= number_format((float)$data['forecast'], 2, ',', '.'); ?> <?= htmlspecialchars($data['satuan']); ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div class="empty">Belum ada hasil WMA. Klik <b>Hitung Semua WMA</b> pada menu Perhitungan WMA terlebih dahulu.</div>
        <?php } ?>
    </div>
</body>
</html>
