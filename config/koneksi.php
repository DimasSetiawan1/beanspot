<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_beanspot"
);

$conn = $koneksi;

if(!$koneksi){
    die("Koneksi database gagal : ".mysqli_connect_error());
}