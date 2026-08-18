<?php
session_start();

if (!isset($_SESSION['login']) || ($_SESSION['level'] ?? '') !== 'cos') {
    header("Location: data_pemesanan.php");
    exit;
}

include "../../config/koneksi.php";
include "../../template/header.php";

$pengajuan = mysqli_query($koneksi, "
    SELECT p.*, b.kode_bahan, b.nama_bahan, b.stok, b.satuan
    FROM transaksi_pemesanan p
    INNER JOIN bahan_baku b ON p.id_bahan = b.id
    WHERE p.status = 'Menunggu'
    ORDER BY p.id DESC
");
?>

<div class="wrapper">
<?php include "../../template/sidebar.php"; ?>
<div class="content">
    <div class="navbar-custom">
        <h3>🔔 Persetujuan Pengajuan Kasir</h3>
        <small class="text-secondary">Periksa dan setujui bahan baku yang diajukan kasir untuk dipesan.</small>
    </div>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'disetujui') { ?>
        <div class="alert alert-success">Pengajuan berhasil disetujui.</div>
    <?php } ?>

    <div class="card-dashboard">
        <?php if (mysqli_num_rows($pengajuan) > 0) { ?>
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr><th>No</th><th>Tanggal</th><th>Pengaju</th><th>Bahan</th><th>Jumlah Pesan</th><th>Stok Saat Ini</th><th>Keterangan</th><th>Konfirmasi COS</th></tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($p = mysqli_fetch_assoc($pengajuan)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($p['tanggal']); ?></td>
                        <td><span class="badge bg-info text-dark">Kasir: <?= htmlspecialchars($p['pengaju'] ?: 'Crew'); ?></span></td>
                        <td><?= htmlspecialchars($p['kode_bahan']); ?> - <?= htmlspecialchars($p['nama_bahan']); ?></td>
                        <td><?= (int)$p['jumlah']; ?> <?= htmlspecialchars($p['satuan']); ?></td>
                        <td><?= (int)$p['stok']; ?> <?= htmlspecialchars($p['satuan']); ?></td>
                        <td><?= htmlspecialchars($p['keterangan'] ?: '-'); ?></td>
                        <td>
                            <form action="proses_persetujuan.php" method="POST" onsubmit="return confirm('Setujui pengajuan pemesanan ini?');">
                                <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">
                                <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-check"></i> Setujui</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div class="text-center text-secondary py-4">Tidak ada pengajuan baru dari kasir yang menunggu persetujuan.</div>
        <?php } ?>
    </div>
</div>
</div>
<?php include "../../template/footer.php"; ?>
