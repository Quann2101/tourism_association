<?php

require_once __DIR__ . '/../config/database.php';
include __DIR__ . '/../uploads/translate.php';
$message = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($password != $confirm_password) {
        $message = "Mật khẩu xác nhận không khớp!";
    } else {
        $check = mysqli_query(
            $conn,
            "SELECT * FROM users
             WHERE username='$username'"
        );

        if (mysqli_num_rows($check) > 0) {
            $message = "Tên đăng nhập đã tồn tại!";
        } else {
            mysqli_query(
                $conn,
                "INSERT INTO users
                (username,password,role)
                VALUES
                ('$username','$password','user')"
            );

            $message = "Đăng ký thành công!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>

    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f172a, #16a34a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-box {
            width: 450px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        h2 {
            text-align: center;
            color: #16a34a;
            margin-bottom: 25px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #15803d;
        }

        .btn-login {
            display: block;
            text-align: center;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 10px;
            margin-top: 12px;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            color: red;
        }

        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        .skiptranslate {
            display: none !important;
        }
    </style>
</head>

<body>
    <div class="register-box">
        <h2>📝 Đăng ký tài khoản</h2>

        <?php if ($message != "") { ?>
            <div class="message">
                <?= $message ?>
            </div>
        <?php } ?>

        <form method="post">
            <input
                type="text"
                name="username"
                placeholder="Tên đăng nhập"
                required>

            <input
                type="password"
                name="password"
                placeholder="Mật khẩu"
                required>

            <input
                type="password"
                name="confirm_password"
                placeholder="Nhập lại mật khẩu"
                required>

            <button
                type="submit"
                name="register">
                Đăng ký
            </button>

            <a href="login.php" class="btn-login">
                🔐 Quay lại đăng nhập
            </a>
        </form>
    </div>
</body>
</html>