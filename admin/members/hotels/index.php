<?php
session_start();

require_once '../../../config/database.php';

$role = $_SESSION['role'] ?? 'guest';

$keyword = "";

if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM hotels
         WHERE hotel_name LIKE '%$keyword%'
         OR address LIKE '%$keyword%'"
    );
} else {
    $result = mysqli_query(
        $conn,
        "SELECT * FROM hotels"
    );
}
?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <title>Quản lý Khách sạn</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        .btn-add {
            background: #28a745;
        }

        .btn-back {
            background: #007bff;
        }

        .btn-edit {
            background: #ffc107;
            color: #000;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-view {
            background: #17a2b8;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-view:hover {
            background: #138496;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .search-box input {
            width: 320px;
            padding: 12px 16px;
            border: none;
            border-radius: 12px;
            background: #fff;
            outline: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
            transition: .25s;
        }

        .search-box input:focus {
            box-shadow: 0 5px 15px rgba(0, 123, 255, .25);
        }

        .search-box button {
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #17a2b8, #007bff);
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        .search-box button:hover {
            transform: translateY(-2px);
        }

        .btn-refresh {
            padding: 12px 18px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-refresh:hover {
            background: #545b62;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            background: white;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .08);
        }

        th {
            background: #007bff;
            color: white;
            padding: 15px;
            font-size: 16px;
            font-weight: 700;
            border: 1px solid #e3e3e3;
        }

        td {
            padding: 15px;
            border: 1px solid #e3e3e3;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f5faff;
        }

        td img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .15);
        }

        .status {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
        }

        td:last-child {
            white-space: nowrap;
        }

        td:last-child a {
            display: inline-block;
            margin: 2px;
        }

        /*=========================
      CĂN CỘT
==========================*/

        th:nth-child(1),
        td:nth-child(1) {
            width: 60px;
            text-align: center;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 160px;
            text-align: center;
        }

        th:nth-child(3),
        td:nth-child(3) {
            width: 260px;
            text-align: left;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 90px;
            text-align: center;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 100px;
            text-align: center;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 150px;
            text-align: center;
        }

        th:nth-child(7),
        td:nth-child(7) {
            width: 150px;
            text-align: center;
        }

        th:nth-child(8),
        td:nth-child(8) {
            width: 150px;
            text-align: center;
        }

        th:nth-child(9),
        td:nth-child(9) {
            width: 260px;
            text-align: center;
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

    <div class="container">
        <div class="top-bar">
            <h2>🏨 Quản lý Khách sạn</h2>
            <form method="GET" class="search-box">

                <input
                    type="text"
                    name="keyword"
                    placeholder="🔍 Tìm khách sạn..."
                    value="<?= $keyword ?>">
                <button type="submit">
                    🔍 Tìm kiếm
                </button>

                <a href="index.php" class="btn-refresh">
                    ↻ Làm mới
                </a>
            </form>

            <div>
                <?php if ($role == 'admin'): ?>
                    <a href="add.php" class="btn btn-add">
                        + Thêm khách sạn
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
                <th>Tên khách sạn</th>
                <th>Số sao</th>
                <th>Số phòng</th>
                <th>Giá thấp nhất</th>
                <th>Giá cao nhất</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['hotel_id'] ?></td>
                    <td>

                        <?php

                        if (!empty($row['image'])) {

                            $image = "../../../" . $row['image'];
                        } else {

                            if ($row['hotel_name'] == "Mường Thanh Luxury Phú Thọ") {
                                $image = "../../../assets/images/hotels/muongthanh.jpg";
                            } elseif ($row['hotel_name'] == "Sài Gòn Phú Thọ Hotel") {
                                $image = "../../../assets/images/hotels/saigonphutho.jpg";
                            } elseif ($row['hotel_name'] == "An Phát Luxury Hotel") {
                                $image = "../../../assets/images/hotels/anphat.jpg";
                            } else {
                                $image = "../../../assets/images/hotels/default.jpg";
                            }
                        }

                        ?>

                        <img
                            src="<?= $image ?>"
                            width="120"
                            height="80"
                            style="object-fit:cover;border-radius:8px;">

                    </td>

                    <td>
                        <a href="view.php?id=<?= $row['hotel_id'] ?>&from=index">
                            <?= $row['hotel_name'] ?>
                        </a>
                    </td>

                    <td>⭐ <?= $row['star_rating'] ?></td>
                    <td><?= $row['total_rooms'] ?></td>
                    <td><?= number_format($row['min_price']) ?> VNĐ</td>
                    <td><?= number_format($row['max_price']) ?> VNĐ</td>

                    <td>
                        <span class="status">
                            <?= $row['status'] ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($role == 'admin'): ?>
                            <a
                                href="edit.php?id=<?= $row['hotel_id'] ?>"
                                class="btn-edit">
                                Sửa
                            </a>
                            <a
                                href="delete.php?id=<?= $row['hotel_id'] ?>"
                                class="btn-delete"
                                onclick="return confirm('Bạn có chắc muốn xóa?')">
                                Xóa
                            </a>
                            <a
                                href="view.php?id=<?= $row['hotel_id'] ?>&from=index"
                                class="btn-view">
                                Xem chi tiết
                            </a>
                        <?php else: ?>
                            <a
                                href="view.php?id=<?= $row['hotel_id'] ?>&from=index"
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