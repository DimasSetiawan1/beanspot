<?php
session_start();
include "config/koneksi.php";

// Cek apakah form dikirim
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("Location: login.php");
    exit;
}

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi, "
    SELECT * FROM user
    WHERE username='$username'
    AND password='$password'
");

if (mysqli_num_rows($query) > 0) {

    $data = mysqli_fetch_assoc($query);

    $_SESSION['login'] = true;
    $_SESSION['id']    = $data['id'];
    $_SESSION['nama']  = $data['nama'];
    $_SESSION['level'] = $data['level'];

    header("Location: dashboard.php");
    exit;

} else {

    echo "<script>
            alert('Username atau Password salah!');
            window.location='login.php';
          </script>";
}
?>