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
                <h3><i class="fa fa-box"></i> Data Bahan Baku</h3>
                <small class="text-secondary">
                    Daftar Persediaan Bahan Baku Beanspot
                </small>
            </div>

            <a href="tambah_bahan.php" class="btn btn-success">
                <i class="fa fa-plus"></i> Tambah Bahan
            </a>

        </div>

        <div class="container-dashboard">

            <div class="card-dashboard">

                <div class="row mb-3">

                    <div class="col-md-4 ms-auto">

                        <input type="text"
                               id="cari"
                               class="form-control"
                               placeholder="🔍 Cari bahan baku...">

                    </div>

                </div>

                <table class="table table-bordered table-hover" id="tabelBahan">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>

                            <th>Kode</th>

                            <th>Nama Bahan</th>

                            <th>Stok</th>

                            <th>Satuan</th>

                            <th>Stok Minimum</th>

                            <th>Status</th>

                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $no=1;

                    $data=mysqli_query($koneksi,"SELECT * FROM bahan_baku ORDER BY id ASC");

                    while($d=mysqli_fetch_assoc($data)){

                    ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td><?= $d['kode_bahan']; ?></td>

                            <td><?= $d['nama_bahan']; ?></td>

                            <td><?= $d['stok']; ?></td>

                            <td><?= $d['satuan']; ?></td>

                            <td><?= $d['stok_minimum']; ?></td>

                            <td>

                            <?php

                            if($d['stok'] <= $d['stok_minimum']){

                                echo "<span class='badge bg-danger'>Stok Menipis</span>";

                            }else{

                                echo "<span class='badge bg-success'>Aman</span>";

                            }

                            ?>

                            </td>

                            <td>

                                <a href="edit_bahan.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">

                                    <i class="fa fa-edit"></i>

                                </a>

                                <a href="hapus_bahan.php?id=<?= $d['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data?')">

                                    <i class="fa fa-trash"></i>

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

<script>

document.getElementById("cari").addEventListener("keyup", function(){

let filter=this.value.toLowerCase();

let tr=document.querySelectorAll("#tabelBahan tbody tr");

tr.forEach(function(row){

let text=row.innerText.toLowerCase();

row.style.display=text.includes(filter)?"":"none";

});

});

</script>

<?php include "../../template/footer.php"; ?>