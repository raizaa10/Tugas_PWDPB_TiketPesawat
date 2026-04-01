<?php
session_start();

// Jika sudah login, redirect ke halaman utama
if (isset($_SESSION['login'])) {
    header("Location: latihan-bab3.php");
    exit;
}

// Proses login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Username dan password sederhana (bisa diganti dengan database)
    if ($username == "admin" && $password == "12345") {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: latihan-bab3.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Pemesanan Tiket</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(120deg, #90EE90, #bbc2b4);
            margin: 0;
            padding: 40px 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-card {
            width: 350px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .login-header {
            background: #32CD32;
            color: #fff;
            text-align: center;
            padding: 20px;
            font-size: 18px;
            letter-spacing: 1px;
        }

        .login-content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        input[type=text],
        input[type=password] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            transition: 0.3s;
            box-sizing: border-box;
        }

        input:focus {
            border-color: #90EE90;
            outline: none;
            box-shadow: 0 0 5px rgba(144, 238, 144, 0.6);
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
        }

        .btn-login {
            background: #00FF7F;
            color: white;
        }

        .btn-login:hover {
            background: #32CD32;
        }

        .error {
            color: #e74c3c;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .info {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">🔐 Login Sistem</div>
    <div class="login-content">

        <?php if (isset($error)) { ?>
            <div class="error"><?= $error ?></div>
        <?php } ?>

        <form method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button class="btn btn-login" name="login">Login</button>
        </form>

        <div class="info">

        </div>

    </div>
</div>

</body>
</html>