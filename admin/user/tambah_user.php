<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SESSION['level'] != "cos") {
    header("Location: ../../dashboard.php");
    exit;
}

include "../../config/koneksi.php";
include "../../template/header.php";
?>

<div class="wrapper">

    <?php include "../../template/sidebar.php"; ?>

    <div class="content">

        <div class="navbar-custom d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3>Tambah User</h3>
                <small class="text-secondary">
                    Tambah pengguna baru
                </small>
            </div>

            <a href="data_user.php" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i>
                Kembali
            </a>

        </div>

        <div class="card shadow-sm">

            <div class="card-body">

                <form action="proses_tambah.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Level</label>

                        <select name="level" class="form-select" required>

                            <option value="">-- Pilih Level --</option>
                            <option value="cos">COS</option>
                            <option value="crew">Crew</option>

                        </select>

                    </div>

                    <button type="submit" class="btn btn-success">

                        <i class="fa fa-save"></i>

                        Simpan

                    </button>

                    <button type="reset" class="btn btn-warning">

                        <i class="fa fa-rotate-left"></i>

                        Reset

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include "../../template/footer.php"; ?>