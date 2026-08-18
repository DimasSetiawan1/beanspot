<?php
session_start();
include "../../config/koneksi.php";

$nama     = mysqli_real_escape_string($conn, $_POST['nama']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$level    = mysqli_real_escape_string($conn, $_POST['level']);

// Cek username
$cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {

    echo "<script>
            alert('Username sudah digunakan!');
            window.location='tambah_user.php';
          </script>";
    exit;
}

// Simpan data
$query = mysqli_query($conn, "INSERT INTO user (nama, username, password, level)
VALUES ('$nama','$username','$password','$level')");

if ($query) {

    echo "<script>
            alert('Data user berhasil ditambahkan!');
            window.location='data_user.php';
          </script>";

} else {

    echo "<script>
            alert('Data user gagal ditambahkan!');
            window.location='tambah_user.php';
          </script>";
}
?>