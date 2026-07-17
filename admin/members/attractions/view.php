<?php

require_once "../../../config/database.php";
$id = (int)($_GET['id'] ?? 0);
$from = $_GET['from'] ?? "index";
/*LẤY THÔNG TIN KHU VUI CHƠI*/
$sql = "
SELECT *
FROM attractions
WHERE attraction_id='$id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {

    die("Không tìm thấy khu vui chơi.");
}

$row = mysqli_fetch_assoc($result);

/*LẤY DANH SÁCH GIÁ VÉ*/
$ticket_sql = "

SELECT *
FROM attraction_tickets
WHERE attraction_id='$id'
ORDER BY price ASC

";

$ticket_result = mysqli_query($conn, $ticket_sql);

/*ẢNH ĐẠI DIỆN*/

if (

    !empty($row['image']) &&

    file_exists("../../../" . $row['image'])

) {

    $image = "../../../" . $row['image'];
} else {

    $image = "../../../uploads/no-image.png";
}


/*GOOGLE MAP*/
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

    <title>

        <?= htmlspecialchars($row['attraction_name']) ?>

    </title>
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
            height: 430px;
            overflow: hidden;
        }

        .banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .container {
            max-width: 1400px;
            margin: -70px auto 40px;
            position: relative;
            padding: 0 25px;
        }

        .main-card {
            background: #fff;
            border-radius: 22px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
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

        .content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 35px;
        }

        .section {
            margin-bottom: 35px;
        }

        .section h2 {
            font-size: 25px;
            margin-bottom: 18px;
            color: #222;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .info-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 18px;
            line-height: 1.8;
        }

        .info-box strong {
            color: #0d6efd;
        }

        .status {
            display: inline-block;
            padding: 7px 18px;
            border-radius: 30px;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
        }

        .status.approved {

            background: #198754;

        }

        .status.pending {
            background: #ffc107;
            color: #000;
        }

        .status.rejected {
            background: #dc3545;
        }

        iframe {
            width: 100%;
            height: 350px;
            border: none;
            border-radius: 15px;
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
        }

        .booking-box input,
        .booking-box select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .booking-btn {
            width: 100%;
            padding: 14px;
            background: #28a745;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
        }

        .booking-btn:hover {
            background: #218838;
        }

        /*DANH SÁCH GIÁ VÉ=*/
        .ticket-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
        }

        .ticket-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .ticket-card:hover {
            transform: translateY(-5px);
        }

        .ticket-card img {
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .ticket-body {
            padding: 16px;
        }

        .ticket-name {
            font-size: 20px;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 12px;
        }

        .ticket-info {
            font-size: 14px;
            color: #555;
            line-height: 1.7;
            margin: 6px 0;
        }

        .price {
            font-size: 24px;
            font-weight: bold;
            color: #dc3545;
            margin: 12px 0;
        }

        .ticket-status {
            display: inline-block;
            margin-top: 10px;
            padding: 7px 16px;
            border-radius: 25px;
            background: #198754;
            color: #fff;
            font-size: 13px;
        }

        .back {
            display: inline-block;
            margin-top: 35px;
            padding: 12px 24px;
            background: #0d6efd;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
        }

        .back:hover {
            background: #0b5ed7;
        }

        @media(max-width:1000px) {
            .content {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .ticket-list {
                grid-template-columns: 1fr;
            }
        }

        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        .skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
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

                <span style="font-size:42px;">🎡</span>

                <h1>

                    <?= htmlspecialchars($row['attraction_name']) ?>

                </h1>

            </div>

            <div class="content">

                <div class="left-side">

                    <div class="section">

                        <h2>Thông tin khu vui chơi</h2>

                        <div class="info-grid">

                            <div class="info-box">

                                <strong>📍 Địa chỉ</strong>

                                <br><br>

                                <?= nl2br(htmlspecialchars($row['address'])) ?>

                            </div>

                            <div class="info-box">

                                <strong>🎢 Loại hình</strong>

                                <br><br>

                                <?= htmlspecialchars($row['attraction_type']) ?>

                            </div>

                            <div class="info-box">

                                <strong>🕒 Giờ hoạt động</strong>

                                <br><br>

                                <?= substr($row['open_time'], 0, 5) ?>
                                -
                                <?= substr($row['close_time'], 0, 5) ?>
                            </div>

                            <div class="info-box">
                                <strong>👥 Sức chứa</strong>
                                <br><br>
                                <?= number_format($row['capacity']) ?>
                                khách
                            </div>

                            <div class="info-box">
                                <strong>📌 Trạng thái</strong>
                                <br><br>
                                <span class="status <?= $row['status'] ?>">
                                    <?php

                                    if ($row['status'] == "approved") {

                                        echo "Đang hoạt động";
                                    } elseif ($row['status'] == "pending") {

                                        echo "Đang chờ duyệt";
                                    } else {

                                        echo "Ngừng hoạt động";
                                    }

                                    ?>
                                </span>

                            </div>

                            <div class="info-box">
                                <strong>🎫 Tổng số loại vé</strong>
                                <br><br>
                                <?php

                                $total_ticket = mysqli_num_rows($ticket_result);

                                echo $total_ticket;

                                ?>

                                loại vé
                            </div>

                        </div>

                    </div>


                    <div class="section">

                        <h2>🗺 Vị trí khu vui chơi</h2>

                        <iframe

                            src="<?= $map ?>"

                            loading="lazy"

                            allowfullscreen>

                        </iframe>

                    </div>

                </div>

                <div class="right-side">

                    <div class="booking-box">

                        <h3>🎟 Đặt vé tham quan</h3>

                        <form method="post">

                            <input

                                type="date"

                                required>

                            <select required>

                                <option>1 người</option>

                                <option>2 người</option>

                                <option>3 người</option>

                                <option>4 người</option>

                                <option>5 người</option>

                                <option>Trên 5 người</option>

                            </select>

                            <button

                                type="button"

                                class="booking-btn"

                                onclick="alert('Chức năng đặt vé sẽ được phát triển sau!')">

                                Đặt ngay

                            </button>

                        </form>

                    </div>

                    <div class="booking-box">

                        <h3>✨ Tiện ích</h3>

                        <p style="margin:10px 0;">🎡 Khu vui chơi</p>

                        <p style="margin:10px 0;">🍴 Khu ẩm thực</p>

                        <p style="margin:10px 0;">🚗 Bãi đỗ xe</p>

                        <p style="margin:10px 0;">🚻 Nhà vệ sinh</p>

                        <p style="margin:10px 0;">📸 Check-in</p>

                        <p style="margin:10px 0;">🛍 Quầy lưu niệm</p>

                    </div>
                </div>
            </div>

            <div class="section">

                <h2>
                    🎫 Danh sách giá vé
                </h2>

                <div class="ticket-list">
                    <?php

                    if (mysqli_num_rows($ticket_result) > 0) {

                        while ($ticket = mysqli_fetch_assoc($ticket_result)) {

                            if (

                                !empty($ticket['image']) &&

                                file_exists("../../../" . $ticket['image'])

                            ) {

                                $ticket_image = "../../../" . $ticket['image'];
                            } else {

                                $ticket_image = "../../../uploads/no-image.png";
                            }

                    ?>
                            <div class="ticket-card">
                                <img src="<?= $ticket_image ?>">
                                <div class="ticket-body">
                                    <div class="ticket-name">

                                        <?= htmlspecialchars($ticket['ticket_name']) ?>

                                    </div>

                                    <div class="ticket-info">

                                        <strong>🎟 Loại vé:</strong>

                                        <?= htmlspecialchars($ticket['ticket_type']) ?>

                                    </div>

                                    <div class="price">

                                        <?= number_format($ticket['price']) ?>

                                        VNĐ

                                    </div>

                                    <div class="ticket-info">

                                        <strong>👤 Đối tượng:</strong>

                                        <?= htmlspecialchars($ticket['age_group']) ?>

                                    </div>

                                    <div class="ticket-info">
                                        <strong>🕒 Thời gian áp dụng:</strong>
                                        <?= htmlspecialchars($ticket['valid_time']) ?>
                                    </div>
                                    <div class="ticket-info">
                                        <strong>📌 Trạng thái:</strong>
                                    </div>

                                    <span class="ticket-status">
                                        <?= htmlspecialchars($ticket['status']) ?>

                                    </span>
                                </div>
                            </div>
                        <?php

                        }
                    } else {
                        ?>

                        <div style="
                            grid-column:1/-1;
                            background:#fff;
                            padding:40px;
                            text-align:center;
                            border-radius:15px;
                            font-size:18px;
                            color:#888;
                            box-shadow:0 5px 20px rgba(0,0,0,.08);
                            ">
                            🎫 Khu vui chơi này hiện chưa cập nhật giá vé.
                        </div>

                    <?php

                    }

                    ?>

                </div>

            </div>

            <?php

            if ($from == "my") {
            ?>
                <a

                    href="my_attraction.php"

                    class="back">
                    ← Quay lại
                </a>

            <?php
            } else {

            ?>
                <a

                    href="index.php"

                    class="back">
                    ← Quay lại
                </a>
            <?php
            }

            ?>
        </div>

    </div>

    <?php

    include "../../../uploads/translate.php";
    ?>
</body>

</html>