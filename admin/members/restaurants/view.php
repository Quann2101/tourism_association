<?php
session_start();
require_once '../../../config/database.php';

$id = $_GET['id'];
$from = $_GET['from'] ?? 'index';
$result = mysqli_query(
    $conn,
    "SELECT * FROM restaurants WHERE restaurant_id='$id'"
);

$row = mysqli_fetch_assoc($result);

?>
<?php

if (!empty($row['image'])) {

    $image = "../../../" . $row['image'];
} else {

    if ($row['restaurant_name'] == "Nhà hàng Sen Vàng") {

        $image = "../../../assets/images/restaurants/senvang.jpg";
    } elseif ($row['restaurant_name'] == "Nhà hàng Hương Quê") {

        $image = "../../../assets/images/restaurants/huongque.jfif";
    } elseif ($row['restaurant_name'] == "Nhà hàng Sông Lô") {

        $image = "../../../assets/images/restaurants/songlo.jfif";
    } else {

        $image = "../../../assets/images/restaurants/default.jpg";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $row['restaurant_name'] ?></title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
        }

        .banner {
            width: 100%;
            max-width: 1100px;
            height: 420px;
            object-fit: cover;
            display: block;
            margin: auto;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .15);
        }

        .container {
            max-width: 1100px;
            margin: 25px auto;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .title {
            font-size: 42px;
            color: #ff7300;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 25px;
        }

        .box {
            background: #fafafa;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .05);
        }

        .box h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #ff7300;
        }

        ul {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        li {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            font-size: 17px;
        }

        .price-box {
            background: linear-gradient(135deg, #ff7300, #ff9f43);
            padding: 25px;
            border-radius: 15px;
            color: white;
            margin-top: 30px;
        }

        .price {
            font-size: 32px;
            font-weight: bold;
        }

        .member {
            font-size: 18px;
            margin-top: 10px;
        }

        .map {
            margin-top: 30px;
        }

        iframe {
            width: 100%;
            height: 350px;
            border: none;
            border-radius: 15px;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 25px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn:hover {
            background: #0056b3;
        }

        .menu-box {
            background: #fff8f2;
            padding: 20px;
            border-radius: 15px;
            margin-top: 20px;
            border: 1px solid #ffe0c2;
        }

        .menu-box h3 {
            color: #fd7e14;
            margin-bottom: 15px;
        }

        .menu-list {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .menu-list li {
            background: white;
            padding: 12px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .phone-list {
            list-style: none;
            padding-left: 15px;
            margin-top: 10px;
        }

        .phone-list li {
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 10px;
            border-left: 4px solid #ff7300;
            font-size: 15px;
        }

        body {
            font-family: 'Segoe UI';
        }

        /* CSS cũ ở trên */

        /* CSS nút đặt bàn */

        .btn-book {
            display: inline-block;
            margin-top: 20px;
            margin-right: 10px;
            padding: 12px 20px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: .3s;
        }

        .btn-book:hover {
            background: #218838;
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

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .menu-item {
            background: white;
            padding: 15px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .menu-item:hover {
            transform: translateY(-4px);
        }

        .menu-item b {
            color: #ff7300;
            font-size: 16px;
        }

        .member b {
            font-size: 24px;
            color: #fff200;
        }

        .price-box {
            padding: 30px;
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

    <img src="<?= $image ?>" class="banner">
    <div class="container">
        <div class="card">

            <div class="title">
                🍽 <?= $row['restaurant_name'] ?>
            </div>

            <div class="price-box">

                <div class="price">
                    Set menu: 2.500.000 VNĐ
                </div>

                <div class="member">
                    🎁 Giá hội viên( giảm 15%):
                    <b>
                        <?= number_format(2500000 * 0.85) ?> VNĐ
                    </b>
                </div>

            </div>

            <div class="grid">
                <div class="box">
                    <h2>📋 Thông tin</h2>
                    <ul>

                        <li>📍 <?= $row['address'] ?></li>
                        <li>

                            📞 <b>Liên hệ:</b>
                            <ul class="phone-list">
                                <?php
                                $phones = explode(",", $row['phone']);

                                foreach ($phones as $item) {
                                ?>
                                    <li>☎ <?= trim($item) ?></li>
                                <?php
                                }
                                ?>
                            </ul>
                        </li>

                        <li>📧 <?= $row['email'] ?></li>
                        <li>🍜 <?= $row['cuisine_type'] ?></li>
                        <li>👥 <?= $row['capacity'] ?> khách</li>
                        <li>🎉 Tiệc liên hoan</li>
                        <li>💍 Tiệc cưới</li>
                        <li>💰 <?= $row['deposit_policy'] ?></li>
                        <li>❌ <?= $row['cancellation_policy'] ?></li>
                        <li>✅ <?= $row['status'] ?></li>
                    </ul>
                </div>


                <div class="box">

                    <h2>🍽 Thực đơn nổi bật</h2>
                    <div class="menu-grid">

                        <?php

                        if ($row['restaurant_name'] == "Nhà hàng Sen Vàng") {

                            $foods = [
                                ["🍤 Tôm hùm", "850.000đ"],
                                ["🦀 Cua biển", "650.000đ"],
                                ["🍲 Lẩu hải sản", "750.000đ"],
                                ["🐟 Cá hồi sốt", "450.000đ"],
                                ["🍗 Gà nướng mật ong", "320.000đ"],
                                ["🥘 Set VIP", "2.500.000đ"]
                            ];
                        } elseif ($row['restaurant_name'] == "Nhà hàng Hương Quê") {

                            $foods = [
                                ["🐓 Gà đồi Phú Thọ", "300.000đ"],
                                ["🐟 Cá suối nướng", "280.000đ"],
                                ["🍖 Thịt lợn bản", "350.000đ"],
                                ["🍚 Cơm lam", "120.000đ"],
                                ["🍲 Lẩu quê", "500.000đ"],
                                ["🥘 Set quê", "1.800.000đ"]
                            ];
                        } else {

                            $foods = [
                                ["🦐 Tôm sông Lô", "450.000đ"],
                                ["🐟 Cá sông", "350.000đ"],
                                ["🦀 Cua đồng", "250.000đ"],
                                ["🍲 Lẩu cá", "550.000đ"],
                                ["🍗 Gà hấp lá chanh", "320.000đ"],
                                ["🥘 Set Sông Lô", "2.200.000đ"]
                            ];
                        }

                        foreach ($foods as $food) {
                        ?>
                            <div class="menu-item">
                                <span><?= $food[0] ?></span>
                                <b><?= $food[1] ?></b>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="map">
                <h2>🗺 Vị trí</h2>
                <?php
                $map = !empty($row['map_link'])
                    ? $row['map_link']
                    : "https://maps.google.com/maps?q=Viet%20Tri&t=&z=13&ie=UTF8&iwloc=&output=embed";
                ?>

                <iframe
                    src="<?= htmlspecialchars($map) ?>"
                    width="100%"
                    height="350"
                    style="border:0;border-radius:10px;"
                    loading="lazy"
                    allowfullscreen>
                </iframe>
            </div>

            <a href="booking.php?id=<?= $row['restaurant_id'] ?>" class="btn-book">
                🍽 Đặt bàn ngay
            </a>

            <?php if ($from == "my") { ?>
                <a href="my_restaurant.php" class="back">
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