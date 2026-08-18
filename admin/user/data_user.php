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

                <h3>👤 Data User</h3>

                <small class="text-secondary">
                    Manajemen Pengguna Sistem
                </small>

            </div>

            <div>

                <a href="tambah_user.php" class="btn btn-success">

                    <i class="fa fa-plus"></i>

                    Tambah User

                </a>

            </div>

        </div>

        <div class="container-dashboard">

            <div class="card-dashboard">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">No</th>

                            <th>Nama</th>

                            <th>Username</th>

                            <th width="120">Level</th>

                            <th width="180">Status</th>

                            <th width="180">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        $no = 1;

                        $data = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id DESC");

                        while ($d = mysqli_fetch_assoc($data)) {

                        ?>

                            <tr>

                                <td><?= $no++; ?></td>

                                <td><?= $d['nama']; ?></td>

                                <td><?= $d['username']; ?></td>

                                <td><?= strtoupper($d['level']); ?></td>

                                <td>

                                    <?php
                                    if ($d['status'] == "aktif") {
                                        echo '<span class="badge bg-success">Aktif</span>';
                                    } else {
                                        echo '<span class="badge bg-danger">Non Aktif</span>';
                                    }
                                    ?>

                                </td>

                                <td>

                                    <a href="edit_user.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">

                                        <i class="fa fa-edit"></i>

                                        Edit

                                    </a>

                                    <a href="hapus_user.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus user?')">

                                        <i class="fa fa-trash"></i>

                                        Hapus

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include "../../template/footer.php"; ?>