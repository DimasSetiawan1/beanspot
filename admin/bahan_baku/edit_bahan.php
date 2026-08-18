<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";
include "../../template/header.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM bahan_baku WHERE id='$id'");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>
            alert('Data tidak ditemukan');
            window.location='data_bahan_baku.php';
          </script>";
    exit;
}
?>

<div class="wrapper">

    <?php include "../../template/sidebar.php"; ?>

    <div class="content">

        <div class="navbar-custom">

            <h3>
                <i class="fa fa-edit"></i>
                Edit Data Bahan Baku
            </h3>

            <small class="text-secondary">
                Ubah informasi bahan baku Beanspot
            </small>

        </div>

        <div class="container-dashboard">

            <div class="card-dashboard">

                <form method="POST" action="proses_edit.php">

                    <input type="hidden" name="id" value="<?= $data['id']; ?>">

                    <div class="mb-3">

                        <label class="form-label">
                            Kode Bahan
                        </label>

                        <input
                            type="text"
                            name="kode_bahan"
                            class="form-control"
                            value="<?= $data['kode_bahan']; ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Bahan
                        </label>

                        <input
                            type="text"
                            name="nama_bahan"
                            class="form-control"
                            value="<?= $data['nama_bahan']; ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Satuan
                        </label>

                        <input
                            type="text"
                            name="satuan"
                            class="form-control"
                            value="<?= $data['satuan']; ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Stok
                        </label>

                        <input
                            type="number"
                            name="stok"
                            class="form-control"
                            value="<?= $data['stok']; ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Stok Minimum
                        </label>

                        <input
                            type="number"
                            name="stok_minimum"
                            class="form-control"
                            value="<?= $data['stok_minimum']; ?>"
                            required>

                    </div>

                    <button type="submit" class="btn btn-primary">

                        <i class="fa fa-save"></i>

                        Simpan Perubahan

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