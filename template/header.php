<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$base = "http://localhost/beanspot/";
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beanspot Inventory System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS Dashboard -->
    <link rel="stylesheet" href="<?= $base ?>assets/css/dashboard.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Poppins',sans-serif;
    }

    body{
        background:#F5F1EA;
        overflow-x:hidden;
    }

    a{
        text-decoration:none;
    }

    .navbar-custom{
        background:#ffffff;
        border-radius:15px;
        padding:20px;
        margin-bottom:20px;
        box-shadow:0 5px 15px rgba(0,0,0,.08);
    }

    .card-dashboard{
        background:#ffffff;
        border-radius:15px;
        padding:20px;
        box-shadow:0 5px 15px rgba(0,0,0,.08);
        transition:.3s;
    }

    .card-dashboard:hover{
        transform:translateY(-4px);
    }

    .card-dashboard h2{
        color:#6F4E37;
        font-weight:bold;
    }

    .card-dashboard h4{
        color:#6F4E37;
        font-weight:600;
    }

    .card-dashboard h5{
        color:#6F4E37;
        font-weight:600;
    }

    .card-dashboard h6{
        color:#555;
        font-weight:600;
    }

    </style>

</head>

<body>