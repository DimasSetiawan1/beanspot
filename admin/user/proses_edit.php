<?php
include "../../config/koneksi.php";

$id       = $_POST['id'];
$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$level    = $_POST['level'];

$query = mysqli_query($conn, "UPDATE user SET
    nama='$nama',
    username='$username',
    password='$password',
    level='$level'
WHERE id='$id'");

if($query){
    echo "<script>
            alert('Data user berhasil diubah');
            window.location='data_user.php';
          </script>";
}else{
    echo "<script>
            alert('Data user gagal diubah');
            window.location='edit_user.php?id=$id';
          </script>";
}