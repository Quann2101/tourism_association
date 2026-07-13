<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

/* Lấy khách sạn của hội viên */
$hotel = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT hotel_id
FROM hotels
WHERE user_id='$user_id'
LIMIT 1
"));

if (!$hotel) {
    die("Bạn chưa có khách sạn.");
}

$hotel_id = $hotel['hotel_id'];

/* Lấy danh sách phòng */
$sql = "
SELECT *
FROM hotel_rooms
WHERE hotel_id='$hotel_id'
ORDER BY room_price ASC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Danh sách phòng</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Segoe UI;
        }

        body {
            background: #eef2f7;
            padding: 30px;
        }

        h2 {
            margin-bottom: 25px;
            color: #0d6efd;
        }

        .room-list {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        .room-card {
            width: 340px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
            transition: .3s;
        }

        .room-card:hover {
            transform: translateY(-5px);
        }

        .room-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .content {
            padding: 18px;
        }

        .title {
            font-size: 22px;
            color: #0d6efd;
            margin-bottom: 12px;
            font-weight: bold;
        }

        .info {
            margin: 8px 0;
            color: #444;
        }

        .price {
            color: #dc3545;
            font-size: 22px;
            font-weight: bold;
            margin: 15px 0;
        }

        .status {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            margin-top: 10px;
        }

        .btn {
            display: inline-block;
            margin-top: 18px;
            padding: 10px 18px;
            background: #17a2b8;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn:hover {
            background: #138496;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 15px;
            font-size: 18px;
            color: #666;
        }
    </style>
</head>

<body>

    <h2>Danh sách phòng của khách sạn</h2>
    <?php if (mysqli_num_rows($result) == 0) { ?>

        <div class="empty">
            Khách sạn của bạn chưa có phòng nào.
        </div>

    <?php } else { ?>

        <div class="room-list">

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <?php

                if (!empty($row['image'])) {
                    $image = "../../../../" . $row['image'];
                } else {
                    $image = "../../../../assets/images/rooms/default.jpg";
                }
                ?>

                <div class="room-card">
                    <img src="<?= $image ?>">

                    <div class="content">

                        <div class="title">
                            <?= htmlspecialchars($row['room_name']) ?>
                        </div>

                        <div class="info">
                            <strong>Loại phòng:</strong>
                            <?= htmlspecialchars($row['room_type']) ?>
                        </div>

                        <div class="price">
                            <?= number_format($row['room_price']) ?> VNĐ
                        </div>

                        <div class="info">
                            👤 Sức chứa:
                            <?= $row['capacity'] ?> người
                        </div>

                        <div class="info">
                            📐 Diện tích:
                            <?= $row['room_area'] ?> m²
                        </div>

                        <div class="info">
                            🛏️ Số lượng:
                            <?= $row['quantity'] ?> phòng
                        </div>

                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>

                        <br>

                        <a
                            href="view.php?id=<?= $row['room_id'] ?>"
                            class="btn">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</body>

</html>