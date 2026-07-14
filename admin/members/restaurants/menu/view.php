<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$id = (int)$_GET['id'];

$sql = "
SELECT rm.*
FROM restaurant_menu rm
JOIN restaurants r
ON rm.restaurant_id=r.restaurant_id
WHERE
rm.menu_id='$id'
AND r.user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {

    die("Không tìm thấy món ăn.");
}

$row = mysqli_fetch_assoc($result);

if (!empty($row['image'])) {

    $image = "../../../../" . $row['image'];
} else {

    $image = "../../../../assets/images/restaurants/default-food.jpg";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>
        Chi tiết món ăn
    </title>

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

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
        }

        h2 {
            color: #0d6efd;
            margin-bottom: 25px;
        }

        .info {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .left {
            flex: 1;
            min-width: 320px;
        }

        .right {
            flex: 1;
            min-width: 320px;
        }

        .left img {
            width: 100%;
            border-radius: 15px;
            object-fit: cover;
            max-height: 400px;
        }

        .item {
            margin-bottom: 18px;
        }

        .item strong {
            display: block;
            margin-bottom: 6px;
            color: #555;
        }

        .value {
            font-size: 17px;
        }

        .price {
            font-size: 28px;
            font-weight: bold;
            color: #dc3545;
        }

        .description {
            line-height: 1.8;
            text-align: justify;
        }

        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 13px 22px;
            background: #6c757d;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <h2>
                🍽️ Chi tiết món ăn
            </h2>

            <div class="info">

                <div class="left">

                    <img src="<?= $image ?>">

                </div>

                <div class="right">
                    <div class="item">

                        <strong>
                            Tên món ăn
                        </strong>

                        <div class="value">

                            <?= htmlspecialchars($row['dish_name']) ?>

                        </div>

                    </div>

                    <div class="item">
                        <strong>
                            Loại món
                        </strong>
                        <div class="value">
                            <?= htmlspecialchars($row['food_type']) ?>
                        </div>

                    </div>

                    <div class="item">

                        <strong>
                            Giá bán
                        </strong>

                        <div class="price">
                            <?= number_format($row['price']) ?> VNĐ
                        </div>

                    </div>

                    <div class="item">

                        <strong>
                            Mô tả
                        </strong>

                        <div class="description">

                            <?=
                            !empty($row['description'])
                                ?
                                nl2br(htmlspecialchars($row['description']))
                                :
                                "Chưa có mô tả."
                            ?>
                        </div>

                    </div>

                    <a
                        href="index.php"
                        class="btn">
                        ← Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>