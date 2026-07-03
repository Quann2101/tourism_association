<?php

session_start();

require_once __DIR__ . '/../config/database.php';
include __DIR__ . '/../uploads/translate.php';
if (isset($_SESSION['username'])) {
    header("Location: /tourism_association/admin/dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['avatar'] = $user['avatar'];

        if ($user['role'] == 'admin') {

            header("Location: ../admin/dashboard.php");
        } else {

            header("Location: ../index.php");
        }

        exit();
    } else {

        $error = "Sai tài khoản hoặc mật khẩu";
    }
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Đăng nhập hệ thống</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f172a, #2563eb);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 420px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        .login-box h2 {
            text-align: center;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 8px rgba(37, 99, 235, 0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #1d4ed8;
        }

        .btn-register {
            display: block;
            width: 100%;
            text-align: center;
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 10px;
            margin-top: 12px;
        }

        .btn-register:hover {
            background: #218838;
        }

        .btn-home {
            display: block;
            width: 100%;
            text-align: center;
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 10px;
            margin-top: 12px;
        }

        .btn-home:hover {
            background: #5a6268;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 13px;
        }
    </style>

</head>

<body>
    <div class="login-box">
        <h2>🏨 HIỆP HỘI DU LỊCH</h2>
        <p class="subtitle">
            Hệ thống quản lý Hiệp hội Du lịch Phú Thọ
        </p>

        <?php
        if ($error != "") {
            echo "<div class='error'>$error</div>";
        }
        ?>

        <form method="POST">

            <div class="form-group">

                <input
                    type="text"
                    name="username"
                    placeholder="Tên đăng nhập"
                    required>

            </div>

            <div class="form-group">

                <input
                    type="password"
                    name="password"
                    placeholder="Mật khẩu"
                    required>
            </div>

            <button name="login">
                🔐 Đăng nhập
            </button>
            <a href="register.php" class="btn-register">
                📝 Đăng ký tài khoản
            </a>

            <a href="../index.php" class="btn-home">
                🏠 Quay về Trang chủ
            </a>
        </form>
    </div>
</body>
</html>