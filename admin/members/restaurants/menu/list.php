<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$restaurant = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT restaurant_id
FROM restaurants
WHERE user_id='$user_id'
LIMIT 1
"));

if (!$restaurant) {
    die("Bạn chưa có nhà hàng.");
}

$restaurant_id = $restaurant['restaurant_id'];

$keyword = mysqli_real_escape_string(
    $conn,
    $_GET['keyword'] ?? ""
);

$type = mysqli_real_escape_string(
    $conn,
    $_GET['food_type'] ?? ""
);

$sql = "
SELECT *
FROM restaurant_menu
WHERE restaurant_id='$restaurant_id'
";

if ($keyword != "") {

    $sql .= "
    AND dish_name LIKE '%$keyword%'
    ";
}

if ($type != "") {
    $sql .= "
    AND food_type='$type'
    ";
}

$sql .= "
ORDER BY food_type,dish_name
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>
        Thực đơn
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
            max-width: 1300px;
            margin: auto;
        }

        .title {
            font-size: 35px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 40px;
            color: #0d6efd;
        }

        .group {
            margin-bottom: 50px;
        }

        .group-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #dc3545;
            border-left: 6px solid #dc3545;
            padding-left: 15px;

        }

        .cards {
            display: grid;
            grid-template-columns:
                repeat(auto-fill, minmax(280px, 1fr));

            gap: 25px;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 18px;
        }

        .name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .price {
            font-size: 22px;
            font-weight: bold;
            color: #e53935;
            margin-bottom: 12px;
        }

        .desc {
            color: #666;
            line-height: 1.6;
        }

        .filter-box {
            display: flex;
            gap: 15px;
            margin: 25px 0;
            flex-wrap: wrap;
        }

        .filter-box input {
            width: 300px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .filter-box select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .filter-box button {
            padding: 12px 18px;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .filter-box a {
            padding: 12px 18px;
            background: #6c757d;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="title">
            🍽️ THỰC ĐƠN
        </div>
        <form method="GET" id="filterForm" class="filter-box">
            <input
                type="text"
                name="keyword"
                placeholder="Tìm món ăn..."
                value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
                onkeyup="searchDelay()">

            <select
                name="food_type"
                onchange="document.getElementById('filterForm').submit()">
                <option value="">-- Tất cả loại món --</option>

                <option value="Món khai vị"
                    <?= (($_GET['food_type'] ?? '') == "Món khai vị") ? "selected" : "" ?>>
                    🥗 Món khai vị
                </option>

                <option value="Món chính"
                    <?= (($_GET['food_type'] ?? '') == "Món chính") ? "selected" : "" ?>>
                    🍛 Món chính
                </option>

                <option value="Món ăn nhẹ"
                    <?= (($_GET['food_type'] ?? '') == "Món ăn nhẹ") ? "selected" : "" ?>>
                    🍟 Món ăn nhẹ
                </option>

                <option value="Món chay"
                    <?= (($_GET['food_type'] ?? '') == "Món chay") ? "selected" : "" ?>>
                    🥬 Món chay
                </option>

                <option value="Lẩu"
                    <?= (($_GET['food_type'] ?? '') == "Lẩu") ? "selected" : "" ?>>
                    🍲 Lẩu
                </option>

                <option value="Nướng"
                    <?= (($_GET['food_type'] ?? '') == "Nướng") ? "selected" : "" ?>>
                    🥩 Nướng
                </option>

                <option value="Hải sản"
                    <?= (($_GET['food_type'] ?? '') == "Hải sản") ? "selected" : "" ?>>
                    🦞 Hải sản
                </option>

                <option value="Tráng miệng"
                    <?= (($_GET['food_type'] ?? '') == "Tráng miệng") ? "selected" : "" ?>>
                    🍰 Tráng miệng
                </option>

                <option value="Đồ uống"
                    <?= (($_GET['food_type'] ?? '') == "Đồ uống") ? "selected" : "" ?>>
                    🥤 Đồ uống
                </option>

            </select>

            <a href="list.php">
                Làm mới
            </a>
        </form>
        <?php

        $current = "";

        while ($row = mysqli_fetch_assoc($result)) {
            if ($current != $row['food_type']) {
                if ($current != "") {

                    echo "</div></div>";
                }

                $current = $row['food_type'];
                echo "<div class='group'>";
                echo "<div class='group-title'>" . $current . "</div>";
                echo "<div class='cards'>";
            }

            $image = "../../../../assets/images/restaurants/default-food.jpg";

            if (!empty($row['image'])) {

                $image = "../../../../" . $row['image'];
            }

        ?>
            <div class="card">
                <img src="<?= $image ?>">
                <div class="card-body">
                    <div class="name">
                        <?= htmlspecialchars($row['dish_name']) ?>
                    </div>

                    <div class="price">

                        <?= number_format($row['price']) ?> VNĐ

                    </div>

                    <div class="desc">
                        <?=
                        !empty($row['description'])
                            ?
                            nl2br(htmlspecialchars($row['description']))
                            :
                            "Chưa có mô tả."
                        ?>
                    </div>
                </div>
            </div>
        <?php

        }

        if ($current != "") {

            echo "</div></div>";
        }

        ?>
    </div>
</body>

</html>