<?php
session_start();
require_once '../../../config/database.php';

if (!isset($_GET['id'])) {
    die("Không tìm thấy khách sạn.");
}

$hotel_id = (int)$_GET['id'];
$from = $_GET['from'] ?? 'index';

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? 'guest';

/*LẤY THÔNG TIN KHÁCH SẠN*/
if ($role == "admin") {

    $sql = "
    SELECT *
    FROM hotels
    WHERE hotel_id='$hotel_id'
    LIMIT 1
    ";
} else {

    $sql = "
    SELECT *
    FROM hotels
    WHERE hotel_id='$hotel_id'
    LIMIT 1
    ";
}

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Khách sạn không tồn tại.");
}
$hotel = mysqli_fetch_assoc($result);
/*ẢNH ĐẠI DIỆN*/

if (!empty($hotel['image'])) {

    $hotelImage = "../../../" . $hotel['image'];

    if (!file_exists($hotelImage)) {
        $hotelImage = "../../../assets/images/hotels/default.jpg";
    }
} else {

    $hotelImage = "../../../assets/images/hotels/default.jpg";
}

/*GOOGLE MAP*/
$map = !empty($hotel['map_link'])
    ? $hotel['map_link']
    : "https://maps.google.com/maps?q=Viet%20Tri&t=&z=13&ie=UTF8&iwloc=&output=embed";

/*LIÊN HỆ*/
$sqlContact = mysqli_query(
    $conn,

    "
    SELECT *
    FROM contacts
    WHERE object_type='hotel'
    AND object_id='$hotel_id'
    AND is_public=1
    ORDER BY sort_order,id
"

);

/*DANH SÁCH PHÒNG*/
$sqlRoom = mysqli_query(
    $conn,
    "
    SELECT *
    FROM hotel_rooms
    WHERE hotel_id='$hotel_id'
    ORDER BY room_id ASC
"

);

?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>

        <?= htmlspecialchars($hotel['hotel_name']) ?>

    </title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI';
        }

        body {
            background: #eef2f7;
            color: #333;
        }

        .banner img {
            width: 100%;
            height: 450px;
            object-fit: cover;
        }

        .container {
            width: 92%;
            margin: auto;
            margin-top: -70px;
            position: relative;
        }

        .main-card {
            background: #fff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .08);
        }

        .title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .title h1 {
            font-size: 38px;
            color: #0d6efd;
        }

        .star {
            color: #ffb400;
            font-size: 22px;
            margin-top: 8px;
        }

        .content {
            display: flex;
            gap: 30px;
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

        .section {
            margin-top: 35px;
        }

        .section h2 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #0d6efd;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .info-item {
            background: #f8fafc;
            padding: 18px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .info-item b {
            display: block;
            margin-bottom: 8px;
            color: #0d6efd;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .contact-item {
            display: flex;
            gap: 12px;
            background: #f8fafc;
            padding: 18px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .icon {
            font-size: 22px;
            width: 30px;
        }

        .contact-item b {
            display: block;
            margin-bottom: 6px;
        }

        .contact-item a {
            color: #0d6efd;
            text-decoration: none;
        }

        .contact-item a:hover {
            text-decoration: underline;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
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

        .room-card {
            background: #fff;
            border-radius: 15px;
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
        }

        .room-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .room-card h3 {
            color: #0d6efd;
            margin-bottom: 15px;
        }

        .room-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 15px;
        }

        .room-info div {
            background: #f8fafc;
            padding: 12px;
            border-radius: 8px;
        }

        .price-public {
            margin-top: 15px;
            font-size: 18px;
            font-weight: 700;
            color: #d9534f;
        }

        .price-member {
            margin-top: 10px;
            font-size: 18px;
            font-weight: 700;
            color: #28a745;
        }

        .discount {
            margin-left: 8px;
            background: #28a745;
            color: #fff;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 13px;
        }

        .price-member {
            color: #198754;
            font-size: 22px;
            font-weight: bold;
            margin-top: 10px;
        }

        .booking-box,
        .extra-box {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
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
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        .booking-btn:hover {
            background: #0b5ed7;
        }

        iframe {
            width: 100%;
            height: 350px;
            border: none;
            border-radius: 15px;
        }

        .back {
            display: inline-block;
            margin-top: 35px;
            padding: 12px 22px;
            background: #0d6efd;
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
        }

        .back:hover {
            background: #0b5ed7;
        }
    </style>

</head>

<body>

    <div class="banner">
        <img src="<?= $hotelImage ?>">
    </div>

    <div class="container">
        <div class="main-card">
            <div class="title">
                <div>
                    <h1>

                        <?= htmlspecialchars($hotel['hotel_name']) ?>

                    </h1>

                    <div class="star">

                        <?php

                        for ($i = 1; $i <= $hotel['star_rating']; $i++) {

                            echo "⭐";
                        }

                        ?>
                    </div>
                </div>
            </div>

            <div class="content">

                <div class="left-side">
                    <!--THÔNG TIN KHÁCH SẠN-->
                    <div class="section">
                        <h2>🏨 Thông tin khách sạn</h2>

                        <div class="info-grid">

                            <div class="info-item">
                                <b>🏢 Loại hình</b>
                                <?= !empty($hotel['hotel_type']) ? htmlspecialchars($hotel['hotel_type']) : 'Chưa cập nhật' ?>
                            </div>

                            <div class="info-item">
                                <b>⭐ Xếp hạng</b>
                                <?= $hotel['star_rating'] ?> Sao
                            </div>

                            <div class="info-item">
                                <b>📍 Địa chỉ</b>
                                <?= !empty($hotel['address']) ? nl2br(htmlspecialchars($hotel['address'])) : 'Chưa cập nhật' ?>
                            </div>

                            <div class="info-item">
                                <b>🛏 Tổng số phòng</b>
                                <?= $hotel['total_rooms'] ?> phòng
                            </div>

                            <div class="info-item">
                                <b>📧 Email</b>

                                <?php if (!empty($hotel['email'])) { ?>

                                    <a href="mailto:<?= $hotel['email'] ?>">

                                        <?= htmlspecialchars($hotel['email']) ?>

                                    </a>

                                <?php } else { ?>
                                    Chưa cập nhật
                                <?php } ?>

                            </div>

                            <div class="info-item">

                                <b>🌐 Website</b>
                                <?php if (!empty($hotel['website'])) { ?>

                                    <a
                                        href="<?= htmlspecialchars($hotel['website']) ?>"
                                        target="_blank">

                                        <?= htmlspecialchars($hotel['website']) ?>
                                    </a>

                                <?php } else { ?>
                                    Chưa cập nhật
                                <?php } ?>
                            </div>

                            <div class="info-item">
                                <b>📌 Trạng thái</b>
                                <?= htmlspecialchars($hotel['status']) ?>
                            </div>
                        </div>
                    </div>
                    <!--THÔNG TIN LIÊN HỆ-->
                    <div class="section">
                        <h2>☎ Thông tin liên hệ</h2>
                        <div class="contact-grid">
                            <?php
                            if (mysqli_num_rows($sqlContact) > 0) {

                                while ($contact = mysqli_fetch_assoc($sqlContact)) {

                            ?>
                                    <div class="contact-item">

                                        <div class="icon">
                                            ☎
                                        </div>

                                        <div>

                                            <b>
                                                <?= htmlspecialchars($contact['contact_name']) ?>

                                            </b>
                                            <?= htmlspecialchars($contact['phone']) ?>
                                        </div>
                                    </div>
                                <?php

                                }
                            } else {
                                ?>
                                <div class="contact-item">
                                    <div class="icon">
                                        ☎
                                    </div>
                                    <div>
                                        Chưa cập nhật số điện thoại.
                                    </div>
                                </div>
                            <?php

                            }

                            ?>

                            <?php if (!empty($hotel['email'])) { ?>
                                <div class="contact-item">
                                    <div class="icon">
                                        📧
                                    </div>
                                    <div>
                                        <b>Email</b>

                                        <a href="mailto:<?= $hotel['email'] ?>">

                                            <?= htmlspecialchars($hotel['email']) ?>

                                        </a>
                                    </div>
                                </div>

                            <?php } ?>

                            <?php if (!empty($hotel['website'])) { ?>
                                <div class="contact-item">
                                    <div class="icon">
                                        🌐
                                    </div>
                                    <div>
                                        <b>Website</b>
                                        <a
                                            href="<?= htmlspecialchars($hotel['website']) ?>"
                                            target="_blank">

                                            <?= htmlspecialchars($hotel['website']) ?>
                                        </a>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <!--GOOGLE MAP-->
                    <div class="section">

                        <h2>🗺 Google Map</h2>

                        <?php

                        if (!empty($hotel['map_link'])) {

                        ?>

                            <iframe
                                src="<?= htmlspecialchars($hotel['map_link']) ?>"
                                loading="lazy"
                                allowfullscreen>
                            </iframe>

                        <?php

                        } else {

                        ?>
                            <div
                                style="
                                    padding:40px;
                                    background:#f5f5f5;
                                    border-radius:12px;
                                    text-align:center;
                                    color:#888;
                                    ">
                                Khách sạn chưa cập nhật Google Map.

                            </div>

                        <?php
                        }
                        ?>
                    </div>

                    <!--DANH SÁCH PHÒNG-->
                    <div class="section">

                        <h2>🛏 Danh sách phòng</h2>
                        <?php

                        if (mysqli_num_rows($sqlRoom) > 0) {

                            while ($room = mysqli_fetch_assoc($sqlRoom)) {

                                if (!empty($room['image'])) {
                                    $roomImage = "../../../" . $room['image'];
                                } else {
                                    $roomImage = "../../../assets/images/rooms/default.jpg";
                                }
                        ?>

                                <div class="room-card">

                                    <img src="<?= $roomImage ?>">

                                    <h3>

                                        <?= htmlspecialchars($room['room_name']) ?>

                                    </h3>

                                    <div class="room-info">

                                        <div>

                                            <b>👥 Sức chứa</b><br>

                                            <?= !empty($room['capacity']) ? $room['capacity'] . " người" : "Đang cập nhật" ?>

                                        </div>

                                        <div>

                                            <b>📐 Diện tích</b><br>

                                            <?= !empty($room['area']) ? $room['area'] . " m²" : "Đang cập nhật" ?>

                                        </div>

                                        <div>
                                            <b>🛏 Loại giường</b><br>
                                            <?= !empty($room['bed_type']) ? htmlspecialchars($room['bed_type']) : "Đang cập nhật" ?>

                                        </div>

                                        <div>
                                            <b>📦 Số lượng phòng</b><br>
                                            <?= !empty($room['quantity']) ? $room['quantity'] : "Đang cập nhật" ?>
                                        </div>

                                    </div>

                                    <div style="margin-top:20px;">

                                        <?php

                                        $roomPrice = (float)$room['room_price'];

                                        $discount = (float)$room['member_discount'];

                                        $memberPrice = $roomPrice;

                                        if ($discount > 0) {
                                            $memberPrice = $roomPrice - ($roomPrice * $discount / 100);
                                        }

                                        ?>

                                        <div class="price-public">
                                            Giá công khai:
                                            <strong>

                                                <?= number_format($roomPrice) ?> VNĐ

                                            </strong>
                                        </div>

                                        <?php if (($role == "member" || $role == "admin") && $discount > 0) { ?>

                                            <div class="price-member">
                                                Giá hội viên:
                                                <strong>

                                                    <?= number_format($memberPrice) ?> VNĐ

                                                </strong>

                                                <span class="discount">

                                                    (-<?= rtrim(rtrim($discount, '0'), '.') ?>%)

                                                </span>

                                            </div>
                                        <?php } ?>

                                    </div>
                                    <?php

                                    if (!empty($room['description'])) {

                                    ?>

                                        <div style="margin-top:18px;line-height:1.7;">

                                            <?= nl2br(htmlspecialchars($room['description'])) ?>

                                        </div>
                                    <?php

                                    }

                                    ?>

                                    <div style="margin-top:25px;">
                                        <a
                                            href="../../../booking.php?room_id=<?= $room['room_id'] ?>"
                                            class="booking-btn"
                                            style="display:inline-block;text-decoration:none;text-align:center;">
                                            Đặt phòng
                                        </a>
                                    </div>
                                </div>
                            <?php

                            }
                        } else {

                            ?>
                            <div style="
                                    padding:40px;
                                    background:#fafafa;
                                    border-radius:15px;
                                    text-align:center;
                                    font-size:18px;
                                    color:#777;
                                    ">
                                Khách sạn chưa cập nhật danh sách phòng.
                            </div>
                        <?php

                        }

                        ?>

                    </div>

                </div>

                <!-- RIGHT SIDE -->
                <div class="right-side">

                    <div class="booking-box">
                        <h3>
                            🏨 Thông tin nhanh
                        </h3>

                        <p style="margin-bottom:12px;">

                            <b>Khách sạn:</b><br>

                            <?= htmlspecialchars($hotel['hotel_name']) ?>

                        </p>

                        <p style="margin-bottom:12px;">

                            <b>Loại hình:</b><br>

                            <?= htmlspecialchars($hotel['hotel_type']) ?>

                        </p>

                        <p style="margin-bottom:12px;">

                            <b>Số sao:</b><br>

                            <?= str_repeat("⭐", $hotel['star_rating']) ?>

                        </p>

                        <p style="margin-bottom:12px;">

                            <b>Số phòng:</b><br>

                            <?= $hotel['total_rooms'] ?>

                        </p>

                        <p>

                            <b>Trạng thái:</b><br>

                            <?= htmlspecialchars($hotel['status']) ?>

                        </p>

                    </div>

                    <div class="extra-box">

                        <h3>
                            📞 Liên hệ nhanh
                        </h3>

                        <?php

                        mysqli_data_seek($sqlContact, 0);

                        if (mysqli_num_rows($sqlContact) > 0) {

                            while ($phone = mysqli_fetch_assoc($sqlContact)) {

                        ?>
                                <p style="margin-bottom:10px;">
                                    <b>
                                        <?= htmlspecialchars($phone['contact_name']) ?>

                                    </b><br>
                                    <?= htmlspecialchars($phone['phone']) ?>

                                </p>
                            <?php

                            }
                        } else {

                            ?>
                            <p>
                                Chưa cập nhật.
                            </p>
                        <?php
                        }
                        ?>
                    </div>

                    <a
                        href="javascript:history.back()"
                        class="back">
                        ← Quay lại
                    </a>
                </div>
            </div>
        </div>
</body>

</html>