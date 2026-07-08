<?php
session_start();

require_once '../../../config/database.php';
$from = $_GET['from'] ?? 'index';
$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM hotels
WHERE hotel_id=$id"
);

$row = mysqli_fetch_assoc($result);
$map = !empty($row['map_link'])
    ? $row['map_link']
    : "https://maps.google.com/maps?q=Phu%20Tho&t=&z=13&ie=UTF8&iwloc=&output=embed";
$success = false;
if (isset($_POST['book'])) {

    $room = $_POST['room_type'];

    if ($room == "single") {
        $roomName = "Phòng đơn";
    } else {
        $roomName = "Phòng đôi";
    }

    $success = true;
}

/* Ảnh */

if (!empty($row['image'])) {
    $image = "../../../" . $row['image'];

    if (!file_exists($image)) {
        $image = "../../../assets/images/hotels/default.jpg";
    }
} else {
    $image = "../../../assets/images/hotels/default.jpg";
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $row['hotel_name'] ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI';
            background: #f4f6f9;
        }

        .banner img {
            width: 100%;
            height: 450px;
            object-fit: cover;
        }

        .container {
            width: 90%;
            margin: auto;
            margin-top: -70px;
            position: relative;
        }

        .main-card {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        .content {
            display: flex;
            gap: 35px;
            margin-top: 30px;
            align-items: flex-start;
        }

        .left-side {
            flex: 2;
        }

        .right-side {
            flex: 1;
            position: sticky;
            top: 20px;
        }

        .left-side {
            flex: 2;
        }

        .right-side {
            flex: 1;
        }

        .booking-box,
        .extra-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .booking-box h3,
        .extra-box h3 {
            margin-bottom: 15px;
        }

        .booking-box input,
        .booking-box select {
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .booking-btn {
            width: 100%;
            padding: 14px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        .booking-btn:hover {
            background: #0056b3;
        }

        .title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .title h1 {
            font-size: 42px;
            color: #007bff;
        }

        .price-box {
            display: flex;
            gap: 20px;
            margin: 25px 0;
            flex-wrap: wrap;
        }

        .price {
            background: white !important;
            color: #333 !important;
            border: 1px solid #eee;
            padding: 20px;
            border-radius: 15px;
            width: 280px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
            line-height: 1.8;
            transition: .3s;
        }

        .price:hover {
            transform: translateY(-5px);
        }

        .room-title {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 15px;
        }

        .price-label {
            color: #666;
            font-size: 14px;
        }

        .price-value {
            font-size: 26px;
            font-weight: bold;
            color: #e63946;
            margin-bottom: 15px;
        }

        .member-price {
            color: #28a745;
            font-size: 22px;
            font-weight: bold;
        }

        .normal {
            background: #dc3545;
        }

        .member {
            background: #28a745;
        }

        .member-lock {
            background: #6c757d;
            color: white;
            flex: 1;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            max-width: 250px;
        }

        .section {
            margin-top: 35px;
        }

        .section h2 {
            font-size: 28px;
            margin-bottom: 18px;
            color: #222;
            font-weight: 700;

        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;

        }

        .info-list li {
            list-style: none;
            margin: 15px 0;
            font-size: 16px;
        }

        .info-list li a {
            color: #1877f2;
            text-decoration: none;
            font-weight: 500;
        }

        .info-list li a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        .item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 12px;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .contact-item {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 15px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 16px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .05);
        }

        .icon {
            font-size: 20px;
            min-width: 25px;
        }

        .contact-item:hover {
            transform: translateY(-3px);
            transition: .3s;
        }

        .phone-list li {
            margin: 10px 0;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .gallery img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            transition: .3s;
        }

        .gallery img:hover {
            transform: scale(1.03);

        }

        .gallery img {
            width: 250px;
            height: 170px;
            border-radius: 10px;
            object-fit: cover;

        }

        iframe {
            width: 100%;
            height: 350px;
            border: none;
            border-radius: 15px;
            margin-top: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);

        }

        .back {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 10px;

        }

        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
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
    <div class="banner">
        <img src="<?= $image ?>">
    </div>

    <div class="container">
        <div class="main-card">
            <div class="title">
                🏨
                <h1>

                    <?= $row['hotel_name'] ?>

                </h1>
            </div>

            <div class="price-box">

                <div class="price">

                    <div class="room-title">
                        🛏 Phòng đơn
                    </div>

                    <div class="price-label">
                        Giá niêm yết
                    </div>

                    <div class="price-value">
                        <?= number_format($row['min_price']) ?> VNĐ
                    </div>

                    <?php if (
                        isset($_SESSION['role']) &&
                        (
                            $_SESSION['role'] == 'member' ||
                            $_SESSION['role'] == 'admin'
                        )
                    ): ?>

                        <div class="price-label">
                            Giá hội viên
                        </div>
                        <div class="member-price">
                            <?= number_format($row['min_price'] * 0.9) ?> VNĐ
                        </div>

                    <?php else: ?>

                        <div class="price-label">
                            🔒 Giá hội viên
                        </div>

                        <div class="member-price">
                            Đăng ký hội viên để xem
                        </div>

                    <?php endif; ?>

                </div>

                <div class="price">

                    <div class="room-title">
                        🛏🛏 Phòng đôi
                    </div>

                    <div class="price-label">
                        Giá niêm yết
                    </div>

                    <div class="price-value">
                        <?= number_format($row['max_price']) ?> VNĐ
                    </div>

                    <?php if (
                        isset($_SESSION['role']) &&
                        (
                            $_SESSION['role'] == 'member' ||
                            $_SESSION['role'] == 'admin'
                        )
                    ): ?>

                        <div class="price-label">
                            Giá hội viên
                        </div>

                        <div class="member-price">
                            <?= number_format($row['max_price'] * 0.9) ?> VNĐ
                        </div>

                    <?php else: ?>

                        <div class="price-label">
                            🔒 Giá hội viên
                        </div>

                        <div class="member-price">
                            Đăng ký hội viên để xem
                        </div>

                    <?php endif; ?>

                </div>

            </div>
            <div class="content">
                <div class="left-side">
                    <div class="section">
                        <h2>
                            Thông tin
                        </h2>

                        <div class="info">
                            <div class="item">
                                📍 <?= $row['address'] ?>
                            </div>

                            <div class="item">
                                ⭐ <?= $row['star_rating'] ?> sao
                            </div>

                            <div class="item">
                                🛏 <?= $row['total_rooms'] ?> phòng

                            </div>
                            <?php

                            if ($row['hotel_name'] == "An Phát Luxury Hotel") {
                                $tiktok = "@anphatluxury";
                                $fanpage = "anphathotel";
                            } elseif ($row['hotel_name'] == "Mường Thanh Luxury Phú Thọ") {
                                $tiktok = "@muongthanh";
                                $fanpage = "muongthanhhotel";
                            } else {
                                $tiktok = "@saigonphutho";
                                $fanpage = "saigonphuthohotel";
                            }
                            ?>

                            <div class="item">

                                📌 <?= $row['status'] ?>
                            </div>
                        </div>
                    </div>

                    <div class="section">
                        <h2>📞 Liên hệ</h2>
                        <div class="contact-grid">
                            <div class="contact-item">
                                <span class="icon">☎</span>
                                <div>
                                    <b>Lễ tân</b><br>
                                    02103616666
                                </div>
                            </div>
                            <div class="contact-item">
                                <span class="icon">📞</span>
                                <div>
                                    <b>Đặt phòng</b><br>
                                    02103616667
                                </div>
                            </div>

                            <div class="contact-item">
                                <span class="icon">👨‍💼</span>
                                <div>
                                    <b>Quản lý</b><br>
                                    02103616668
                                </div>
                            </div>

                            <div class="contact-item">
                                <span class="icon">📧</span>
                                <div>
                                    <b>Email</b><br>
                                    <?= $row['email'] ?>
                                </div>
                            </div>

                            <div class="contact-item">
                                <span class="icon">🎵</span>
                                <div>
                                    <b>Tiktok</b><br>
                                    <?= $tiktok ?>
                                </div>
                            </div>

                            <div class="contact-item">
                                <span class="icon">📘</span>
                                <div>
                                    <b>Facebook</b><br>
                                    <?= $fanpage ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section">

                        <h2>
                            Ảnh phòng
                        </h2>

                        <div class="gallery">
                            <img src="<?= $image ?>">
                            <img src="<?= $image ?>">
                            <img src="<?= $image ?>">
                        </div>
                    </div>

                    <div class="section">
                        <h2>
                            Vị trí
                        </h2>
                        <?php
                        $map = !empty($row['map_link'])
                            ? $row['map_link']
                            : "https://maps.google.com/maps?q=Viet%20Tri&t=&z=13&ie=UTF8&iwloc=&output=embed";
                        ?>

                        <iframe
                            src="<?= htmlspecialchars($map) ?>"
                            width="100%"
                            height="350"
                            style="border:0;"
                            loading="lazy"
                            allowfullscreen>
                        </iframe>

                    </div>
                </div>
                <div class="right-side">
                    <div class="booking-box">
                        <h3>🏨 Đặt phòng ngay</h3>
                        <?php if ($success) { ?>

                            <div class="success-msg">
                                ✅ Đặt phòng thành công! Chúng tôi sẽ liên hệ với bạn sớm.
                            </div>
                        <?php } ?>

                        <form method="POST">

                            <input type="date"
                                name="checkin"
                                required>

                            <input type="date"
                                name="checkout"
                                required>

                            <select name="room_type">

                                <option value="single">
                                    🛏 Phòng đơn
                                </option>

                                <option value="double">
                                    🛏🛏 Phòng đôi
                                </option>

                            </select>

                            <select name="guest">

                                <option>
                                    1 khách
                                </option>

                                <option>
                                    2 khách
                                </option>

                                <option>
                                    3 khách
                                </option>

                                <option>
                                    4 khách
                                </option>

                            </select>

                            <button
                                type="submit"
                                name="book"
                                class="booking-btn">

                                Đặt ngay

                            </button>

                        </form>
                    </div>

                    <div class="extra-box">
                        <h3>✨ Tiện ích</h3>
                        <p>📶 Wifi miễn phí</p>
                        <p>🏊 Hồ bơi</p>
                        <p>🍽 Nhà hàng</p>
                        <p>🚗 Bãi đỗ xe</p>
                        <p>🏋 Phòng Gym</p>
                    </div>

                    <div class="extra-box">
                        <h3>🕒 Thông tin thêm</h3>
                        <p>Check-in: 14:00</p>
                        <p>Check-out: 12:00</p>
                        <p>Không hút thuốc</p>
                    </div>
                </div>
            </div>
            <?php if ($from == "my") { ?>

                <a href="my_hotel.php" class="back">
                    ← Quay lại
                </a>

            <?php } else { ?>

                <a href="index.php" class="back">
                    ← Quay lại
                </a>
            <?php } ?>
        </div>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>