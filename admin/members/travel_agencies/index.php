<?php
session_start();
require_once '../../../config/database.php';
$role = $_SESSION['role'] ?? 'guest';
$keyword = "";

if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM travel_agencies
        WHERE agency_name LIKE '%$keyword%'
        OR business_type LIKE '%$keyword%'
        OR address LIKE '%$keyword%'"
    );
} else {
    $result = mysqli_query(
        $conn,
        "SELECT * FROM travel_agencies"
    );
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Quản lý Lữ hành</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 30px;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        /*==========================
        TOP BAR
==========================*/

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-bottom: 30px;
        }

        .top-bar h2 {
            margin: 0;
            font-size: 34px;
            font-weight: 700;
            color: #2c3e50;
            white-space: nowrap;
        }

        /*==========================
        SEARCH
==========================*/

        .search-box {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            flex: 1;
            margin: 0;
        }

        .search-box input {
            width: 420px;
            height: 50px;
            padding: 0 18px;
            border: none;
            border-radius: 14px;
            background: white;
            outline: none;
            font-size: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .search-box input:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(111, 66, 193, .18);
        }

        .search-box button {
            height: 50px;
            padding: 0 22px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #6f42c1, #8e44ad);
            color: white;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .3s;
        }

        .search-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(111, 66, 193, .3);
        }

        .btn-refresh {
            height: 50px;
            padding: 0 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-refresh:hover {
            background: #545b62;
            transform: translateY(-2px);
        }

        /*==========================
      ACTION BUTTON
==========================*/

        .action-buttons {
            display: flex;
            gap: 12px;
            white-space: nowrap;
        }

        .btn {
            height: 50px;
            padding: 0 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            font-size: 15px;
            transition: .3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-add {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .btn-back {
            background: linear-gradient(135deg, #007bff, #0d6efd);
        }

        /*==========================
      TABLE
==========================*/

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        table th {
            background: linear-gradient(135deg, #6f42c1, #8e44ad);
            color: white;
            padding: 18px;
            text-align: center;
            font-size: 15px;
            border-right: 1px solid rgba(255, 255, 255, .2);
        }

        table th:last-child {
            border-right: none;
        }

        table td {
            padding: 18px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #edf1f5;
            border-right: 1px solid #edf1f5;
        }

        table td:last-child {
            border-right: none;
        }

        table tr:hover {
            background: #faf8ff;
        }

        /*==========================
        IMAGE
==========================*/

        table img {
            width: 170px;
            height: 110px;
            object-fit: contain;
            background: white;
            padding: 8px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        /*==========================
        STATUS
==========================*/

        .status {
            display: inline-block;
            min-width: 120px;
            padding: 10px 18px;
            background: #28a745;
            color: white;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(40, 167, 69, .25);
        }

        /*==========================
      BUTTON TABLE
==========================*/

        .btn-edit {
            display: inline-block;
            padding: 10px 16px;
            background: #ffc107;
            color: #222;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-edit:hover {
            background: #ffca2c;
        }

        .btn-delete {
            display: inline-block;
            padding: 10px 16px;
            background: #dc3545;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-delete:hover {
            background: #bb2d3b;
        }

        .btn-view {
            display: inline-block;
            padding: 10px 16px;
            background: linear-gradient(135deg, #17a2b8, #0d6efd);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-view:hover {
            transform: translateY(-2px);
        }

        /*==========================
      COLUMN WIDTH
==========================*/

        th:nth-child(1),
        td:nth-child(1) {
            width: 70px;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 200px;
        }

        th:nth-child(3),
        td:nth-child(3) {
            width: 280px;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 220px;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 180px;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 180px;
        }

        th:nth-child(7),
        td:nth-child(7) {
            width: 260px;
        }

        td:last-child {
            white-space: nowrap;
        }

        td:last-child a {
            margin: 2px;
        }

        /*==========================
 GOOGLE TRANSLATE
==========================*/

        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        .skiptranslate {
            display: none !important;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="top-bar">

            <h2>🚌 Quản lý Công ty Lữ hành</h2>

            <form method="GET" class="search-box">

                <input
                    type="text"
                    name="keyword"
                    placeholder="🔍 Tìm công ty lữ hành..."
                    value="<?= $keyword ?>">

                <button type="submit">
                    🔍 Tìm kiếm
                </button>

                <a href="index.php" class="btn-refresh">
                    ↻ Làm mới
                </a>

            </form>

            <div class="action-buttons">

                <?php if ($role == 'admin'): ?>

                    <a href="add.php" class="btn btn-add">
                        + Thêm
                    </a>

                <?php endif; ?>

                <a href="../index.php" class="btn btn-back">
                    ← Hội viên
                </a>

            </div>

        </div>

        <table>

            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên công ty</th>
                <th>Người đại diện</th>
                <th>Loại hình</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['agency_id'] ?></td>
                    <td>
                        <?php

                        if (!empty($row['image'])) {

                            $image = "../../../" . $row['image'];
                        } else {
                            if ($row['agency_name'] == "Vietravel Phú Thọ") {
                                $image = "../../../assets/images/travel_agencies/vietravel.webp";
                            } elseif ($row['agency_name'] == "Saigontourist Phú Thọ") {
                                $image = "../../../assets/images/travel_agencies/saigontourist.jfif";
                            } elseif ($row['agency_name'] == "Hùng Vương Travel") {
                                $image = "../../../assets/images/travel_agencies/hungvuongtravel.png";
                            } elseif ($row['agency_name'] == "TravelViet") {
                                $image = "../../../assets/images/travel_agencies/travelviet.webp";
                            } else {
                                $image = "../../../assets/images/travel_agencies/default.png";
                            }
                        }
                        ?>
                        <img
                            src="<?= $image ?>"
                            width="100"
                            height="80"
                            style="
                        object-fit:contain;
                        border-radius:8px;
                        background:white;
                        padding:5px;
                        box-shadow:0 2px 6px rgba(0,0,0,0.2);
                        ">
                    </td>

                    <td>
                        <a href="view.php?id=<?= $row['agency_id'] ?>">
                            <?= $row['agency_name'] ?>
                        </a>
                    </td>
                    <td><?= $row['representative'] ?></td>
                    <td><?= $row['business_type'] ?></td>
                    <td><?= $row['status'] ?></td>

                    <td>
                        <?php if ($role == 'admin'): ?>
                            <a
                                href="edit.php?id=<?= $row['agency_id'] ?>"
                                class="btn-edit">
                                Sửa
                            </a>

                            <a
                                href="delete.php?id=<?= $row['agency_id'] ?>"
                                class="btn-delete"
                                onclick="return confirm('Bạn có chắc muốn xóa?')">
                                Xóa
                            </a>
                            <a
                                href="view.php?id=<?= $row['agency_id'] ?>"
                                class="btn-view">
                                Xem chi tiết
                            </a>
                        <?php else: ?>
                            <a
                                href="view.php?id=<?= $row['agency_id'] ?>"
                                class="btn-view">
                                Xem chi tiết
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>