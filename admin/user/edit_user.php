<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$base = "../../";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM user WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

include "../../template/header.php";
?>

<div class="wrapper">

    <?php include "../../template/sidebar.php"; ?>

    <div class="content">

        <div class="navbar-custom d-flex justify-content-between align-items-center">

            <div>

                <h3>Edit User</h3>

                <small class="text-secondary">
                    Ubah Data Pengguna
                </small>

            </div>

            <div>

                <a href="data_user.php" class="btn btn-secondary">

                    <i class="fa fa-arrow-left"></i>

                    Kembali

                </a>

            </div>

        </div>

        <div class="container-dashboard">

            <div class="card-dashboard">

                <form action="proses_edit.php" method="POST">

                    <input type="hidden" name="id" value="<?= $data['id']; ?>">

                    <div class="mb-3">

                        <label class="form-label">
                            Nama
                        </label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            value="<?= $data['nama']; ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            value="<?= $data['username']; ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="text"
                            name="password"
                            class="form-control"
                            value="<?= $data['password']; ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Level
                        </label>

                        <select name="level" class="form-select">

                            <option value="crew"
                                <?= ($data['level'] == "crew") ? "selected" : ""; ?>>
                                Crew
                            </option>

                            <option value="cos"
                                <?= ($data['level'] == "cos") ? "selected" : ""; ?>>
                                COS
                            </option>

                        </select>

                    </div>

                    <button type="submit" class="btn btn-primary">

                        <i class="fa fa-save"></i>

                        Simpan Perubahan

                    </button>

                    <a href="data_user.php" class="btn btn-danger">

                        Batal

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include "../../template/footer.php"; ?>