<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Beanspot Inventory</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * { box-sizing:border-box; }

        body {
            min-height:100vh;
            margin:0;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
            background:linear-gradient(135deg, #f8ead9, #e8c6a5);
            font-family:'Poppins', Arial, sans-serif;
        }

        .login-container {
            width:100%;
            max-width:420px;
        }

        .login-card {
            width:100%;
            padding:38px;
            border:1px solid rgba(255,255,255,.75);
            border-radius:22px;
            background:rgba(255,253,250,.96);
            box-shadow:0 15px 35px rgba(91,55,33,.18);
        }

        .coffee-logo {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:68px;
            height:68px;
            border-radius:50%;
            color:#fff;
            background:linear-gradient(135deg, #6f3f24, #9a623e);
            font-size:30px;
        }

        .login-card h2 {
            color:#59321e;
            font-size:25px;
            font-weight:700;
        }

        .login-card label {
            margin-bottom:7px;
            color:#5e3a29;
            font-size:14px;
            font-weight:600;
        }

        .login-card .form-control {
            height:47px;
            border:1px solid #dec1a7;
            border-radius:10px;
            font-size:14px;
        }

        .login-card .form-control:focus {
            border-color:#8a5a38;
            box-shadow:0 0 0 .2rem rgba(138,90,56,.16);
        }

        .btn-login {
            height:47px;
            border:0;
            border-radius:10px;
            color:#fff;
            background:linear-gradient(110deg, #6f3f24, #8a5a38);
            font-weight:600;
        }

        .btn-login:hover {
            color:#fff;
            background:linear-gradient(110deg, #59321e, #754624);
        }

        @media (max-width:480px) {
            body { padding:16px; }
            .login-card { padding:30px 24px; }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="text-center mb-4">
                <i class="fa-solid fa-mug-hot coffee-logo"></i>
                <h2 class="mt-3 mb-1">Beanspot Inventory</h2>
                <p class="text-muted mb-0">Selamat Datang</p>
            </div>

            <form action="cek_login.php" method="POST">
                <div class="mb-3">
                    <label for="username">Username</label>
                    <input id="username" type="text" class="form-control" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="mb-4">
                    <label for="password">Password</label>
                    <input id="password" type="password" class="form-control" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Login
                </button>
            </form>
        </div>
    </div>
</body>
</html>
