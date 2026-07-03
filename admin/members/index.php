<?php
session_start();

$role = $_SESSION['role'] ?? 'guest';

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Hội viên</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
        }

        .container {
            width: 90%;
            margin: auto;
            padding: 50px;
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
            color: #2c3e50;
            font-size: 42px;
        }

        .member-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .box:hover {
            transform: translateY(-8px);
        }

        .box a {
            text-decoration: none;
            color: #333;
            font-size: 28px;
            font-weight: bold;
        }

        .buttons {
            margin-top: 45px;
            text-align: center;
        }

        .btn {

            display: inline-block;
            padding: 15px 25px;
            margin: 8px;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            transition: .3s;

        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .home {
            background: #0d6efd;
        }

        .dashboard {
            background: #28a745;
        }

        .business {
            background: #fd7e14;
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
    <div class="container">
        <h1>👥 Danh sách Hội viên</h1>
        <div class="member-grid">

            <div class="box">
                <a href="hotels/index.php">
                    🏨
                    <br><br>
                    Khách sạn
                </a>
            </div>

            <div class="box">
                <a href="restaurants/index.php">
                    🍽
                    <br><br>
                    Nhà hàng
                </a>
            </div>

            <div class="box">
                <a href="attractions/index.php">
                    🎡
                    <br><br>
                    Khu vui chơi
                </a>
            </div>

            <div class="box">
                <a href="travel_agencies/index.php">
                    🚌
                    <br><br>
                    Lữ hành
                </a>
            </div>
        </div>

        <div class="buttons">
            <a
                href="../../index.php"
                class="btn home">
                🏠 Trang chủ
            </a>

            <?php if ($role == "member") { ?>
                <a
                    href="my_business.php"
                    class="btn business">
                    🏢 Quản lý doanh nghiệp của tôi
                </a>
            <?php } ?>

            <?php if ($role == "admin") { ?>
                <a
                    href="../dashboard.php"
                    class="btn dashboard">
                    📊 Dashboard
                </a>
            <?php } ?>
        </div>
    </div>
    <?php include '../../uploads/translate.php'; ?>
</body>
</html>