<?php

require_once '../../../config/database.php';

$id = $_GET['id'];
$from = $_GET['from'] ?? 'index';
$result = mysqli_query(
    $conn,
    "SELECT * FROM attractions WHERE attraction_id='$id'"
);

$row = mysqli_fetch_assoc($result);
$map = $row['map_link'];

/* Ảnh */
if (!empty($row['image'])) {

    // Nếu DB đã lưu uploads/...
    if (file_exists("../../../" . $row['image'])) {

        $image = "../../../" . $row['image'];
    }
    // Nếu DB chỉ lưu tên file
    elseif (file_exists("../../../uploads/attractions/" . $row['image'])) {

        $image = "../../../uploads/attractions/" . $row['image'];
    } else {

        $image = "../../../assets/images/attractions/default.jpg";
    }
} elseif ($row['attraction_name'] == "Công viên Văn Lang") {

    $image = "../../../assets/images/attractions/vanlang.webp";
} elseif ($row['attraction_name'] == "Vườn Vua Resort & Villas") {

    $image = "../../../assets/images/attractions/vuonvua.jpg";
} elseif ($row['attraction_name'] == "Đầm Ao Châu") {

    $image = "../../../assets/images/attractions/aochau.jpg";
} elseif ($row['attraction_name'] == "Khu Di tích lịch sử Đền Hùng") {

    $image = "../../../assets/images/attractions/denhung.webp";
} else {

    $image = "../../../assets/images/attractions/default.jpg";
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $row['attraction_name'] ?></title>
    <style>
        body {
            font-family: 'Segoe UI';
            background: #eef2f7;
            margin: 0;
            padding: 0;
        }

        .banner {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: -80px auto 30px;
            position: relative;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .1);
        }

        h1 {
            margin-bottom: 25px;
            color: #17a2b8;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 12px;
        }

        .label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #666;
        }

        .ticket-box {
            display: flex;
            gap: 20px;
            margin: 30px 0;
        }

        .ticket {
            flex: 1;
            background: white;
            border-radius: 18px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);

            display: flex;
            flex-direction: column;
            justify-content: center;

            min-height: 180px;
            transition: .3s;
        }

        .ticket:hover {
            transform: translateY(-5px);
        }

        .ticket h3 {
            color: #0d6efd;
            margin-bottom: 10px;
            font-size: 22px;
        }

        .ticket-label {
            color: #777;
            font-size: 15px;
            margin-top: 10px;
        }

        .normal-price {
            color: #e63946;
            font-size: 28px;
            font-weight: bold;
            margin: 8px 0;
        }

        .member-price {
            color: #28a745;
            font-size: 28px;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 8px 16px;
            background: #28a745;
            color: white;
            border-radius: 30px;
        }

        .map {
            margin-top: 30px;
            border-radius: 15px;
            overflow: hidden;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 25px;
            margin-right: 10px;
        }

        .btn-book {
            background: #28a745;
            color: white;
        }

        .btn-back {
            background: #007bff;
            color: white;
        }

        .btn:hover {
            opacity: .9;
            transform: translateY(-2px);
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

        .back {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 10px;

        }
    </style>
</head>

<body>
    <img
        src="<?= $image ?>"
        class="banner">

    <div class="container">
        <div class="card">
            <h1>
                🎡 <?= $row['attraction_name'] ?>
            </h1>

            <div class="info-grid">
                <div class="info-box">
                    <span class="label">
                        📍 Địa chỉ
                    </span>
                    <?= $row['address'] ?>
                </div>

                <div class="info-box">
                    <span class="label">
                        🕒 Giờ mở cửa
                    </span>
                    <?= $row['open_time'] ?>
                    -
                    <?= $row['close_time'] ?>
                </div>

                <div class="info-box">
                    <span class="label">
                        👥 Sức chứa
                    </span>
                    <?= $row['capacity'] ?> khách
                </div>

                <div class="info-box">
                    <span class="label">
                        🎢 Loại hình
                    </span>
                    <?= $row['attraction_type'] ?>
                </div>

                <div class="info-box">
                    <span class="label">
                        📌 Trạng thái
                    </span>

                    <span class="status">
                        <?= $row['status'] ?>
                    </span>
                </div>
            </div>

            <div class="ticket-box">
                <div class="ticket">
                    <h3>🎫 Vé người lớn</h3>
                    <div class="ticket-label">
                        Giá niêm yết
                    </div>

                    <div class="normal-price">
                        <?= number_format($row['adult_ticket']) ?> VNĐ
                    </div>

                    <div class="ticket-label">
                        🎁 Giá hội viên
                    </div>

                    <div class="member-price">
                        <?= number_format($row['adult_ticket'] * 0.9) ?> VNĐ
                    </div>
                </div>

                <div class="ticket">
                    <h3>🧒 Vé trẻ em</h3>

                    <div class="ticket-label">
                        Giá niêm yết
                    </div>

                    <div class="normal-price">
                        <?= number_format($row['child_ticket']) ?> VNĐ
                    </div>

                    <div class="ticket-label">
                        🎁 Giá hội viên
                    </div>

                    <div class="member-price">
                        <?= number_format($row['child_ticket'] * 0.9) ?> VNĐ
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-box">
                    <span class="label">
                        👨‍👩‍👧 Độ tuổi phù hợp
                    </span>

                    Mọi lứa tuổi
                </div>

                <div class="info-box">
                    <span class="label">
                        🎠 Hoạt động nổi bật
                    </span>

                    Trò chơi giải trí, check-in, tham quan
                </div>

                <div class="info-box">
                    <span class="label">
                        🎁 Ưu đãi hội viên
                    </span>

                    Giảm 10% giá vé
                </div>

                <div class="info-box">
                    <span class="label">
                        ☎ Liên hệ
                    </span>

                    Lễ tân: 0210xxxxxxx
                </div>
            </div>

            <div class="map">
                <h2>🗺 Bản đồ</h2>
                <iframe
                    src="<?= $map ?>"
                    width="100%"
                    height="350"
                    style="border:0;"
                    loading="lazy">
                </iframe>
            </div>
            <a
                href="booking.php?id=<?= $row['attraction_id'] ?>"
                class="btn btn-book">
                🎟 Đặt vé
            </a>

            <?php if ($from == "my") { ?>
                <a href="my_attraction.php" class="back">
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