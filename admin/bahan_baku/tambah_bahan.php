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

        <div class="navbar-custom">

            <h3>
                <i class="fa fa-plus"></i>
                Tambah Bahan Baku
            </h3>

            <small class="text-secondary">
                Tambahkan data bahan baku baru
            </small>

        </div>

        <div class="container-dashboard">

            <div class="card-dashboard">

                <form action="proses_tambah.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Kode Bahan</label>
                        <input type="text" name="kode_bahan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Bahan</label>
                        <input type="text" name="nama_bahan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Satuan</label>

                        <select name="satuan" class="form-control" required>
                            <option value="">-- Pilih Satuan --</option>
                            <option>Kg</option>
                            <option>Liter</option>
                            <option>Pcs</option>
                            <option>Botol</option>
                            <option>Pack</option>
                        </select>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" name="stok_minimum" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save"></i>
                        Simpan
                    </button>

                    <a href="data_bahan_baku.php" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i>
                        Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include "../../template/footer.php"; ?>