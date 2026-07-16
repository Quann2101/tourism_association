<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$agency = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT agency_id
FROM travel_agencies
WHERE user_id='$user_id'
LIMIT 1
"));

if (!$agency) {
    die("Bạn chưa có công ty lữ hành.");
}

$agency_id = $agency['agency_id'];

$sql = "
SELECT *
FROM travel_tours
WHERE agency_id='$agency_id'
ORDER BY price ASC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Danh sách tour</title>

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

        .tour-list {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        .tour-card {
            width: 350px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
            transition: .3s;
        }

        .tour-card:hover {
            transform: translateY(-6px);
        }

        .tour-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .content {
            padding: 20px;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .info {
            margin: 8px 0;
            color: #444;
            line-height: 1.6;
        }

        .price {
            margin: 15px 0;
            font-size: 24px;
            font-weight: bold;
            color: #dc3545;
        }

        .status {
            display: inline-block;
            padding: 8px 16px;
            background: #28a745;
            color: #fff;
            border-radius: 20px;
            font-size: 14px;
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
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            font-size: 18px;
            color: #666;
        }
    </style>
</head>

<body>

    <h2>Danh sách tour du lịch</h2>

    <?php
    if (mysqli_num_rows($result) == 0) {
    ?>

        <div class="empty">
            Công ty của bạn chưa có tour nào.
        </div>

    <?php
    } else {
    ?>

        <div class="tour-list">
            <?php
            while ($row = mysqli_fetch_assoc($result)) {

                if (!empty($row['image'])) {
                    $image = "../../../../" . $row['image'];
                } else {
                    $image = "../../../../assets/images/no-image.png";
                }
            ?>

                <div class="tour-card">

                    <img src="<?= $image ?>">

                    <div class="content">

                        <div class="title">
                            <?= htmlspecialchars($row['tour_name']) ?>
                        </div>

                        <div class="info">
                            📍 <strong>Điểm đến:</strong>
                            <?= htmlspecialchars($row['destination']) ?>
                        </div>

                        <div class="info">
                            🚌 <strong>Khởi hành:</strong>
                            <?= htmlspecialchars($row['departure_place']) ?>
                        </div>

                        <div class="info">
                            🕒 <strong>Thời gian:</strong>
                            <?= htmlspecialchars($row['duration']) ?>
                        </div>

                        <div class="info">
                            🚗 <strong>Phương tiện:</strong>
                            <?= htmlspecialchars($row['transport']) ?>
                        </div>

                        <div class="price">
                            <?= number_format($row['price']) ?> VNĐ
                        </div>

                        <div class="info">
                            👥 <strong>Số khách:</strong>
                            <?= $row['max_people'] ?> người
                        </div>

                        <div class="info">
                            📅 <strong>Ngày khởi hành:</strong>
                            <?= date("d/m/Y", strtotime($row['departure_date'])) ?>
                        </div>

                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                        <br>

                        <a
                            href="view.php?id=<?= $row['tour_id'] ?>"
                            class="btn">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    <?php
    }
    ?>
</body>

</html>