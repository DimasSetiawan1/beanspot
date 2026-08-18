<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";
include "../../template/header.php";
?>

<div class="wrapper">

<?php include "../../template/sidebar.php"; ?>

<div class="content">

    <div class="navbar-custom d-flex justify-content-between align-items-center">

        <div>
            <h3>Tambah Pemakaian</h3>
            <small class="text-secondary">
                Input Pemakaian Bahan Baku
            </small>
        </div>

    </div>

    <div class="container-dashboard">

        <div class="card-dashboard">

            <form action="proses_tambah.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        Nama Bahan
                    </label>

                    <select name="id_bahan" class="form-control" required>

                        <option value="">
                            -- Pilih Bahan --
                        </option>

                        <?php

                        $query = mysqli_query($koneksi, "SELECT * FROM bahan_baku ORDER BY nama_bahan ASC");

                        while($bahan = mysqli_fetch_assoc($query)){
                        ?>

                            <option value="<?= $bahan['id']; ?>">

                                <?= $bahan['nama_bahan']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Jumlah Pemakaian
                    </label>

                    <input
                        type="number"
                        name="jumlah"
                        class="form-control"
                        placeholder="Masukkan jumlah pemakaian"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="<?= date('Y-m-d'); ?>"
                        class="form-control"
                        required>

                </div>

                <button class="btn btn-success">

                    <i class="fa fa-save"></i>

                    Simpan

                </button>

                <a href="data_pemakaian.php" class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</div>

<?php include "../../template/footer.php"; ?>