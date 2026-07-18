<?php
session_start();
require_once '../../../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$from = $_GET['from'] ?? 'index';

$sql = "
SELECT *
FROM restaurants
WHERE restaurant_id='$id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy nhà hàng.");
}

$row = mysqli_fetch_assoc($result);

/* Ảnh đại diện */

if (!empty($row['image'])) {

    $image = "../../../" . $row['image'];
} else {

    $image = "../../../assets/images/restaurants/default.jpg";
}


/* Danh sách liên hệ */

$sqlContact = mysqli_query(

    $conn,

    "
SELECT *
FROM contacts
WHERE object_type='restaurant'
AND object_id='" . $row['restaurant_id'] . "'
AND is_public=1
ORDER BY sort_order,id
"

);


/* Album ảnh */
$sqlGallery = mysqli_query(

    $conn,

    "
    SELECT *
    FROM gallery_images
    WHERE object_type='restaurant'
    AND object_id='" . $row['restaurant_id'] . "'
    ORDER BY sort_order,image_id DESC
    "

);

/* Menu */

$sqlMenu = mysqli_query(

    $conn,

    "
SELECT *
FROM restaurant_menu
WHERE restaurant_id='" . $row['restaurant_id'] . "'
ORDER BY menu_id DESC
"

);
?>

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($row['restaurant_name']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f3f6fb;
            padding: 30px;
            color: #333;
        }

        .banner {
            width: 100%;
            max-width: 1200px;
            height: 420px;
            object-fit: cover;
            display: block;
            margin: auto;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .18);
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .title {
            font-size: 40px;
            color: #fd7e14;
            font-weight: bold;
            margin-bottom: 25px;
        }

        /*THÔNG TIN */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .box {
            background: #fafafa;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .box h2 {
            color: #fd7e14;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .box ul {
            list-style: none;
        }

        .box ul li {
            padding: 13px 0;
            border-bottom: 1px solid #ececec;
            line-height: 1.7;
        }

        /*SỐ ĐIỆN THOẠI */
        .phone-list {
            margin-top: 12px;
            padding: 0;
        }

        .phone-list li {
            list-style: none;
            background: white;
            border-left: 5px solid #fd7e14;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        /*MENU */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 15px;
        }

        .menu-item {
            background: white;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
            transition: .25s;
        }

        .menu-item:hover {
            transform: translateY(-4px);
        }

        .menu-item b {
            color: #fd7e14;
            font-size: 16px;
        }

        /*ALBUM */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 18px;
        }

        .gallery-image {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 14px;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
        }

        .gallery-image:hover {
            transform: scale(1.06);
        }

        /* MAP */
        .map {
            margin-top: 35px;
        }

        .map iframe {
            width: 100%;
            height: 420px;
            border: none;
            border-radius: 15px;
        }

        /* BUTTON */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .btn-book,
        .back {
            padding: 13px 24px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: .25s;
        }

        .btn-book {
            background: #28a745;
        }

        .btn-book:hover {
            background: #218838;
        }

        .back {
            background: #0d6efd;
        }

        .back:hover {
            background: #0b5ed7;
        }

        /* LIGHTBOX*/

        #lightbox {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .92);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        #lightbox img {
            max-width: 92%;
            max-height: 92%;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .5);
        }

        /* RESPONSIVE */
        @media(max-width:900px) {

            .grid {
                grid-template-columns: 1fr;
            }

            .title {
                font-size: 30px;
            }

            .banner {
                height: 260px;
            }

        }
    </style>

<body>
    <img src="<?= $image ?>" class="banner">

    <div class="container">

        <div class="card">

            <div class="title">
                🍽 <?= htmlspecialchars($row['restaurant_name']) ?>
            </div>

            <div class="grid">
                <!-- THÔNG TIN -->

                <div class="box">

                    <h2>📋 Thông tin nhà hàng</h2>

                    <ul>

                        <li>
                            📍
                            <?= nl2br(htmlspecialchars($row['address'])) ?>
                        </li>

                        <?php if (mysqli_num_rows($sqlContact) > 0) { ?>

                            <li>

                                <b>📞 Liên hệ</b>

                                <ul class="phone-list">
                                    <?php
                                    while ($phone = mysqli_fetch_assoc($sqlContact)) {
                                    ?>
                                        <li>

                                            <b><?= htmlspecialchars($phone['contact_name']) ?>:</b>

                                            <?= htmlspecialchars($phone['phone']) ?>

                                        </li>

                                    <?php } ?>

                                </ul>

                            </li>

                        <?php } ?>

                        <?php if (!empty($row['email'])) { ?>
                            <li>
                                📧
                                <?= htmlspecialchars($row['email']) ?>

                            </li>

                        <?php } ?>


                        <?php if (!empty($row['cuisine_type'])) { ?>

                            <li>
                                🍜
                                <?= htmlspecialchars($row['cuisine_type']) ?>
                            </li>

                        <?php } ?>

                        <?php if (!empty($row['capacity'])) { ?>

                            <li>
                                👥
                                Sức chứa

                                <b><?= number_format($row['capacity']) ?></b>
                                khách

                            </li>

                        <?php } ?>


                        <?php if (!empty($row['total_food'])) { ?>

                            <li>
                                🍽

                                Tổng món:

                                <b><?= number_format($row['total_food']) ?></b>

                            </li>

                        <?php } ?>


                        <?php if (!empty($row['deposit_policy'])) { ?>

                            <li>
                                💰
                                Đặt cọc:
                                <?= nl2br(htmlspecialchars($row['deposit_policy'])) ?>

                            </li>

                        <?php } ?>

                        <?php if (!empty($row['cancellation_policy'])) { ?>

                            <li>

                                ❌
                                Hủy bàn:
                                <?= nl2br(htmlspecialchars($row['cancellation_policy'])) ?>
                            </li>
                        <?php } ?>

                        <li>
                            ✅
                            Trạng thái:
                            <b><?= htmlspecialchars($row['status']) ?></b>
                        </li>
                    </ul>
                </div>

                <!-- MENU -->

                <div class="box">

                    <h2>🍽 Thực đơn</h2>

                    <?php

                    if (mysqli_num_rows($sqlMenu) > 0) {

                    ?>

                        <div class="menu-grid">

                            <?php

                            while ($menu = mysqli_fetch_assoc($sqlMenu)) {

                            ?>

                                <div class="menu-item">

                                    <span>

                                        <?= htmlspecialchars($menu['dish_name']) ?>

                                    </span>

                                    <b>

                                        <?= number_format($menu['price']) ?>

                                        VNĐ

                                    </b>

                                </div>

                            <?php } ?>

                        </div>

                    <?php

                    } else {

                    ?>

                        <p style="color:#888">
                            Nhà hàng chưa cập nhật thực đơn.
                        </p>
                    <?php } ?>
                </div>
            </div>

            <!-- ALBUM ẢNH -->
            <?php

            if (mysqli_num_rows($sqlGallery) > 0) {

            ?>

                <div class="box" style="margin-top:30px;">

                    <h2>🖼 Album hình ảnh</h2>

                    <div style="display:flex;flex-wrap:wrap;gap:15px;">

                        <?php

                        while ($gallery = mysqli_fetch_assoc($sqlGallery)) {

                        ?>

                            <img
                                src="../../../<?= $gallery['image'] ?>"
                                class="gallery-image"
                                style="
                            width:180px;
                            height:130px;
                            object-fit:cover;
                            border-radius:12px;
                            cursor:pointer;
                            transition:.3s;
                            border:3px solid #fff;
                            box-shadow:0 3px 12px rgba(0,0,0,.15);">

                        <?php } ?>

                    </div>

                </div>

            <?php } ?>
            <!-- GOOGLE MAP -->

            <?php if (!empty($row['map_link'])) { ?>

                <div class="map">

                    <h2>🗺 Vị trí nhà hàng</h2>

                    <iframe
                        src="<?= htmlspecialchars($row['map_link']) ?>"
                        loading="lazy"
                        allowfullscreen>
                    </iframe>

                </div>

            <?php } ?>

            <!-- NÚT CHỨC NĂNG -->
            <div style="margin-top:35px;display:flex;gap:15px;flex-wrap:wrap;">

                <a
                    href="booking.php?id=<?= $row['restaurant_id'] ?>"
                    class="btn-book">
                    🍽 Đặt bàn ngay
                </a>

                <?php if ($from == "my") { ?>

                    <a
                        href="my_restaurant.php"
                        class="back">
                        ← Quay lại
                    </a>

                <?php } else { ?>
                    <a
                        href="index.php"
                        class="back">

                        ← Quay lại

                    </a>

                <?php } ?>
            </div>
        </div>
    </div>
    <!-- LIGHTBOX -->
    <div
        id="lightbox"
        onclick="closeImage()"
        style="
        display:none;
        position:fixed;
        left:0;
        top:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,.9);
        justify-content:center;
        align-items:center;
        z-index:9999;">

        <img
            id="lightbox-img"
            style="
        max-width:92%;
        max-height:92%;
        border-radius:15px;
        box-shadow:0 10px 40px rgba(0,0,0,.5);">

    </div>

    <?php include '../../../uploads/translate.php'; ?>
    <script>
        document.querySelectorAll(".gallery-image").forEach(function(img) {

            img.onclick = function() {

                document.getElementById("lightbox").style.display = "flex";

                document.getElementById("lightbox-img").src = this.src;

            };

        });

        function closeImage() {

            document.getElementById("lightbox").style.display = "none";

        }
    </script>
</body>

</html>