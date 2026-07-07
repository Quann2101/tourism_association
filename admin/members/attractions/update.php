<?php
session_start();
require_once '../../../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    (
        $_SESSION['role'] != 'admin' &&
        $_SESSION['role'] != 'member'
    )
) {
    header("Location:index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

if ($_SESSION['role'] == "admin") {

    $sql = "
        SELECT *
        FROM attractions
        ORDER BY attraction_id DESC
    ";
} else {

    $sql = "
        SELECT *
        FROM attractions
        WHERE user_id='$user_id'
        ORDER BY attraction_id DESC
    ";
}

$result = mysqli_query($conn, $sql);

$title = "Cập nhật khu vui chơi";

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
?>

<div class="main">
    <style>
        .page-title {
            font-size: 32px;
            font-weight: bold;
            color: #17a2b8;
            margin-bottom: 25px;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .service-card {
            background: #fff;
            border-radius: 20px;
            padding: 25px 30px;
            display: flex;
            align-items: center;
            gap: 30px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .08);
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .12);
        }

        .service-image {
            width: 220px;
            flex-shrink: 0;
        }

        .service-image img {
            width: 100%;
            height: 155px;
            object-fit: cover;
            border-radius: 15px;
            border: 1px solid #ddd;
        }

        .service-info {
            flex: 1;
        }

        .service-info h3 {
            margin: 0;
            color: #17a2b8;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.3;
        }

        .address {
            margin-top: 10px;
            color: #666;
            font-size: 17px;
        }

        .status {
            display: inline-block;
            margin-top: 18px;
            margin-bottom: 14px;
            padding: 8px 18px;
            border-radius: 30px;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
        }

        .active {
            background: #28a745;
        }

        .stop {
            background: #dc3545;
        }

        .button-group {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-width: 170px;

            padding: 10px 18px;

            border-radius: 10px;

            text-decoration: none;

            font-size: 15px;

            font-weight: 600;

            transition: .25s;
        }

        .btn-basic {
            background: #17a2b8;
            color: #fff;
        }

        .btn-basic:hover {
            background: #138496;
            transform: translateY(-2px);
        }

        .btn-service {
            background: #ffc107;
            color: #222;
        }

        .btn-service:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }

        .empty {
            background: #fff;
            padding: 80px;
            border-radius: 20px;
            text-align: center;
            color: #777;
            font-size: 22px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .08);
        }

        @media (max-width: 900px) {

            .service-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .service-image {
                width: 100%;
            }

            .service-image img {
                height: 220px;
            }

            .button-group {
                width: 100%;
            }

            .btn {
                flex: 1;
                min-width: unset;
            }
        }
    </style>

    <h2 class="page-title">
        📝 Cập nhật khu vui chơi
    </h2>

    <div class="wrapper">
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <?php

                if (!empty($row['image'])) {

                    if (file_exists("../../../uploads/attractions/" . $row['image'])) {

                        $image = "../../../uploads/attractions/" . $row['image'];
                    } elseif (file_exists("../../../" . $row['image'])) {

                        $image = "../../../" . $row['image'];
                    } else {

                        $image = "../../../assets/images/attractions/default.jpg";
                    }
                } else {

                    $image = "../../../assets/images/attractions/default.jpg";
                }

                ?>

                <div class="service-card">
                    <div class="service-image">
                        <img src="<?= $image ?>">
                    </div>

                    <div class="service-info">
                        <h3>
                            🎡 <?= htmlspecialchars($row['attraction_name']) ?>
                        </h3>

                        <div class="address">
                            📍 <?= htmlspecialchars($row['address']) ?>
                        </div>

                        <div style="margin-top:18px;">
                            <?php if ($row['status'] == "Hoạt động") { ?>

                                <span class="status active">
                                    Hoạt động
                                </span>

                            <?php } else { ?>

                                <span class="status stop">
                                    Tạm ngưng
                                </span>

                            <?php } ?>

                        </div>

                        <a class="btn btn-basic"
                            href="my_attraction.php?action=edit&id=<?= $row['attraction_id'] ?>&tab=basic">
                            📝 Thông tin cơ bản
                        </a>

                        <a class="btn btn-service"
                            href="my_attraction.php?action=edit&id=<?= $row['attraction_id'] ?>&tab=service">
                            ⚙ Thông tin dịch vụ
                        </a>
                    </div>
                </div>
            <?php } ?>

        <?php } else { ?>
            <div class="empty">
                Bạn chưa có khu vui chơi nào.
            </div>
        <?php } ?>
    </div>

    <?php
    include "../../layouts/footer.php";
    ?>