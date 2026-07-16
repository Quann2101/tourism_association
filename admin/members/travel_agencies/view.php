<?php
session_start();
require_once '../../../config/database.php';

$id = (int)$_GET['id'];

$sql = "
SELECT *
FROM travel_agencies
WHERE agency_id='$id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy công ty.");
}

$row = mysqli_fetch_assoc($result);

$success = false;

if (isset($_POST['book'])) {
    $success = true;
}

/*Danh sách tour của công ty*/

$tourResult = mysqli_query($conn, "
SELECT *
FROM travel_tours
WHERE agency_id='$id'
ORDER BY departure_date ASC,tour_id DESC
");

if (!empty($row['image'])) {
    $image = "../../../" . $row['image'];
} else {
    $image = "../../../assets/images/travel_agencies/default.png";
}

if (!empty($row['map_link'])) {
    $map = $row['map_link'];
} else {
    $map = "https://maps.google.com/maps?q=Phu%20Tho&output=embed";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title><?= htmlspecialchars($row['agency_name']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: #eef2f7;
        }

        .banner {
            width: 100%;
            height: 420px;
            overflow: hidden;
        }

        .banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .container {
            max-width: 1380px;
            margin: -70px auto 40px;
            position: relative;
            padding: 0 25px;
        }

        .main-card {
            background: #fff;
            border-radius: 22px;
            padding: 38px;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .08);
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
            font-weight: 700;
        }

        .content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 35px;
        }

        .section {
            margin-bottom: 35px;
        }

        .section h2 {
            font-size: 24px;
            font-weight: 700;
            color: #222;
            margin-bottom: 18px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .item {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 12px;
            font-size: 15px;
            line-height: 1.8;
            word-break: break-word;
        }

        iframe {
            width: 100%;
            height: 360px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        }

        .booking-box {
            background: #f8f9fa;
            padding: 22px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .booking-box h3 {
            color: #0d6efd;
            margin-bottom: 18px;
            font-size: 22px;
        }

        .booking-box input,
        .booking-box select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 12px;
            font-size: 15px;
        }

        .booking-btn {
            width: 100%;
            padding: 13px;
            background: #28a745;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .25s;
        }

        .booking-btn:hover {
            background: #218838;
        }

        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        /*================ DANH SÁCH TOUR ================*/

        .tour-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 15px;
            margin-top: 18px;
        }

        .tour-card {
            background: #fff;
            border: 1px solid #ececec;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
            transition: .25s;
        }

        .tour-card img {
            width: 100%;
            height: 130px;
            object-fit: cover;
        }

        .tour-body {
            padding: 12px;
        }

        .tour-name {
            font-size: 18px;
            font-weight: 700;
            color: #0d6efd;
            line-height: 1.4;
            margin-bottom: 8px;
        }

        .tour-info {
            font-size: 13px;
            line-height: 1.5;
            margin: 4px 0;
            color: #555;
        }

        .price {
            font-size: 18px;
            font-weight: 700;
            color: #dc3545;
            margin: 10px 0;
        }

        .status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            background: #28a745;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }
        /*================ QUAY LẠI ================*/

        .back {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 22px;
            background: #0d6efd;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: .25s;
        }

        .back:hover {
            background: #0b5ed7;
        }

        /*================ RESPONSIVE ================*/

        @media(max-width:1000px) {

            .content {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .tour-list {
                grid-template-columns: 1fr;
            }

            .banner {
                height: 280px;
            }

            .title h1 {
                font-size: 30px;
            }

            .main-card {
                padding: 25px;
            }

            iframe {
                height: 300px;
            }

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
                🚌
                <h1><?= htmlspecialchars($row['agency_name']) ?></h1>
            </div>

            <div class="content">

                <div class="left-side">

                    <div class="section">

                        <h2>Thông tin công ty</h2>

                        <div class="info-grid">
                            <div class="item"><strong>📍 Địa chỉ</strong><br><?= htmlspecialchars($row['address']) ?></div>
                            <div class="item"><strong>📞 Điện thoại</strong><br><?= htmlspecialchars($row['phone']) ?></div>
                            <div class="item"><strong>📧 Email</strong><br><?= htmlspecialchars($row['email']) ?></div>
                            <div class="item"><strong>🌐 Website</strong><br><?= htmlspecialchars($row['website']) ?></div>
                            <div class="item"><strong>👨 Người đại diện</strong><br><?= htmlspecialchars($row['representative']) ?></div>
                            <div class="item"><strong>📄 Giấy phép</strong><br><?= htmlspecialchars($row['license_number']) ?></div>
                            <div class="item"><strong>🧭 Loại hình</strong><br><?= htmlspecialchars($row['business_type']) ?></div>
                            <div class="item"><strong>📌 Trạng thái</strong><br><?= htmlspecialchars($row['status']) ?></div>
                        </div>

                    </div>

                    <div class="section">

                        <h2>🗺 Bản đồ</h2>

                        <iframe
                            src="<?= $map ?>"
                            loading="lazy">
                        </iframe>
                    </div>
                    <div class="section">

                        <h2>🚌 Danh sách tour của công ty</h2>

                        <?php if (mysqli_num_rows($tourResult) == 0) { ?>

                            <div class="item">
                                Công ty hiện chưa đăng tour nào.
                            </div>

                        <?php } else { ?>

                            <div class="tour-list">

                                <?php while ($tour = mysqli_fetch_assoc($tourResult)) { ?>

                                    <?php

                                    if (!empty($tour['image'])) {
                                        $tourImage = "../../../" . $tour['image'];
                                    } else {
                                        $tourImage = "../../../assets/images/tours/default.jpg";
                                    }

                                    ?>

                                    <div class="tour-card">
                                        <img src="<?= $tourImage ?>">
                                        <div class="tour-body">

                                            <div class="tour-name">
                                                <?= htmlspecialchars($tour['tour_name']) ?>
                                            </div>

                                            <div class="tour-info">
                                                📍 <strong>Điểm đến:</strong><br>
                                                <?= htmlspecialchars($tour['destination']) ?>
                                            </div>

                                            <div class="tour-info">
                                                🚩 <strong>Khởi hành:</strong><br>
                                                <?= htmlspecialchars($tour['departure_place']) ?>
                                            </div>

                                            <div class="tour-info">
                                                🕒 <strong>Thời gian:</strong><br>
                                                <?= htmlspecialchars($tour['duration']) ?>
                                            </div>

                                            <div class="tour-info">
                                                🚌 <strong>Phương tiện:</strong><br>
                                                <?= htmlspecialchars($tour['transport']) ?>
                                            </div>

                                            <div class="tour-info">
                                                👥 <strong>Số khách tối đa:</strong>
                                                <?= number_format($tour['max_people']) ?> người
                                            </div>

                                            <div class="tour-info">
                                                📅 <strong>Ngày khởi hành:</strong>
                                                <?= date("d/m/Y", strtotime($tour['departure_date'])) ?>
                                            </div>

                                            <div class="price">
                                                <?= number_format($tour['price']) ?> VNĐ
                                            </div>

                                            <div class="tour-info">
                                                <strong>Mô tả tour</strong><br>
                                                <?= nl2br(htmlspecialchars($tour['description'])) ?>
                                            </div>

                                            <span class="status">
                                                <?= htmlspecialchars($tour['status']) ?>
                                            </span>

                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="right-side">
                    <div class="booking-box">
                        <h3>🎫 Đặt tour</h3>
                        <?php if ($success) { ?>
                            <div class="success-msg">
                                ✅ Đặt tour thành công.
                            </div>

                        <?php } ?>

                        <form method="POST">

                            <input
                                type="date"
                                required>
                            <select required>
                                <option value="">Số người</option>
                                <option>1 người</option>
                                <option>2 người</option>
                                <option>3 người</option>
                                <option>4 người</option>
                                <option>5 người</option>
                                <option>Đoàn trên 5 người</option>
                            </select>

                            <button
                                type="submit"
                                name="book"
                                class="booking-btn">
                                Đặt ngay
                            </button>

                        </form>

                    </div>
                    <div class="booking-box">
                        <h3>✨ Dịch vụ của công ty</h3>
                        <p>🚌 Tour trong nước</p>
                        <p>🌏 Tour quốc tế</p>
                        <p>🏨 Đặt khách sạn</p>
                        <p>✈ Đặt vé máy bay</p>
                        <p>🚗 Thuê xe du lịch</p>
                        <p>👨‍💼 Hướng dẫn viên</p>
                        <p>📞 Hỗ trợ 24/7</p>
                    </div>
                </div>

            </div>

            <a
                href="index.php"
                class="back">

                ← Quay lại

            </a>
        </div>
    </div>
    <?php include '../../../uploads/translate.php'; ?>

</body>

</html>