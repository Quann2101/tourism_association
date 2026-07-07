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

$title = "Xem thông tin khu vui chơi";

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
?>

<div class="main">
    <style>
        .page-title {
            font-size: 32px;
            color: #17a2b8;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #17a2b8;
            color: #fff;
            padding: 18px;
        }

        td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .thumb {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
        }

        .status {
            padding: 8px 18px;
            border-radius: 30px;
            color: white;
            font-weight: bold;
        }

        .active {
            background: #28a745;
        }

        .stop {
            background: #dc3545;
        }

        .btn-view {
            background: #0d6efd;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-view:hover {
            background: #0b5ed7;
        }

        .empty {
            padding: 50px;
            text-align: center;
            font-size: 18px;
            color: #666;
        }
    </style>

    <h2 class="page-title">
        👁 Danh sách khu vui chơi
    </h2>

    <div class="card">
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <table>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên khu vui chơi</th>
                    <th>Địa chỉ</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>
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

                            <img src="<?= $image ?>" class="thumb">
                        </td>

                        <td>
                            <b><?= htmlspecialchars($row['attraction_name']) ?></b>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['address']) ?>
                        </td>

                        <td>

                            <?php if ($row['status'] == "Hoạt động") { ?>

                                <span class="status active">
                                    Hoạt động
                                </span>

                            <?php } else { ?>
                                <span class="status stop">
                                    Tạm ngưng
                                </span>
                            <?php } ?>
                        </td>

                        <td>
                            <a
                                class="btn-view"

                                href="my_attraction.php?action=view&id=<?= $row['attraction_id'] ?>">
                                👁 Xem
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>

        <?php } else { ?>
            <div class="empty">

                Chưa có khu vui chơi nào.
            </div>

        <?php } ?>
    </div>
    <?php
    include "../../layouts/footer.php";
    ?>