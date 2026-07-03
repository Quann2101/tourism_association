<?php
session_start();

require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$keyword = "";

if (isset($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql = "
    SELECT *
    FROM hotels
    WHERE user_id='$user_id'
    AND (
        hotel_name LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
    )
    ";
} else {

    $sql = "
    SELECT *
    FROM hotels
    WHERE user_id='$user_id'
    ";
}

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Khách sạn của tôi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        /* ================= TOP BAR ================= */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 28px;
        }

        .top-bar h2 {
            font-size: 34px;
            color: #2c3e50;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* ================= SEARCH ================= */
        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            justify-content: center;
        }

        .search-box input {
            width: 300px;
            padding: 11px 15px;
            border: none;
            outline: none;
            border-radius: 12px;
            background: #fff;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .search-box input:focus {
            box-shadow: 0 6px 18px rgba(13, 110, 253, .25);
        }

        .search-box button {
            padding: 11px 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            transition: .3s;
        }

        .search-box button:hover {
            transform: translateY(-2px);
        }

        /* ================= RIGHT BUTTON ================= */
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-shrink: 0;
        }

        /* ================= BUTTON ================= */
        .btn {
            padding: 11px 18px;
            border-radius: 12px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            transition: .25s;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-add {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .btn-back {
            background: linear-gradient(135deg, #6c757d, #495057);
        }

        .btn-refresh {
            padding: 11px 18px;
            border-radius: 12px;
            text-decoration: none;
            background: #6c757d;
            color: #fff;
            font-weight: 600;
            transition: .25s;
        }

        .btn-refresh:hover {
            background: #495057;
        }

        /* ================= TABLE ================= */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        table th {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: #fff;
            padding: 16px;
            border-right: 1px solid rgba(255, 255, 255, .25);
            text-align: center;
        }

        table th:last-child {
            border-right: none;
        }

        table td {
            padding: 16px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #ececec;
            border-right: 1px solid #ececec;
        }

        table td:last-child {
            border-right: none;
        }

        table tr:hover {
            background: #f6fbff;
        }

        /* ================= IMAGE ================= */
        table img {
            width: 150px;
            height: 95px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        /* ================= STATUS ================= */
        .status {
            display: inline-block;
            background: #28a745;
            color: #fff;
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            min-width: 100px;
        }

        /* ================= ACTION ================= */
        td:last-child {
            white-space: nowrap;
        }

        td:last-child a {
            display: inline-block;
            margin: 3px;
        }

        .btn-edit {
            background: #ffc107;
            color: #222;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-view {
            background: #17a2b8;
            color: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-view:hover {
            background: #138496;
        }

        /* ================= COLUMN WIDTH ================= */
        th:nth-child(1),
        td:nth-child(1) {
            width: 70px;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 180px;
        }

        th:nth-child(3) {
            width: 280px;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 90px;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 100px;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 160px;
        }

        th:nth-child(7),
        td:nth-child(7) {
            width: 160px;
        }

        th:nth-child(8),
        td:nth-child(8) {
            width: 130px;
        }

        th:nth-child(9),
        td:nth-child(9) {
            width: 260px;
        }

        /* ================= GOOGLE ================= */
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

            <h2>🏨 Khách sạn của tôi</h2>

            <form method="GET" class="search-box">
                <input
                    type="text"
                    name="keyword"
                    placeholder="🔍 Tìm khách sạn..."
                    value="<?= htmlspecialchars($keyword) ?>">

                <button type="submit">
                    🔍 Tìm kiếm
                </button>

                <a href="my_hotel.php" class="btn-refresh">
                    ↻ Làm mới
                </a>
            </form>

            <div class="action-buttons">

                <a href="add.php" class="btn btn-add">
                    + Thêm khách sạn
                </a>

                <a href="../index.php" class="btn btn-back">
                    ← Quản lý doanh nghiệp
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

                            $image = "../../../assets/images/hotels/default.jpg";
                        }

                        ?>

                        <img
                            src="<?= $image ?>"
                            width="120"
                            height="80"
                            style="object-fit:cover;border-radius:8px;">
                    </td>

                    <td>
                        <a href="view.php?id=<?= $row['hotel_id'] ?>&from=my">
                            <?= htmlspecialchars($row['hotel_name']) ?>
                        </a>
                    </td>

                    <td>
                        ⭐ <?= $row['star_rating'] ?>
                    </td>

                    <td>
                        <?= $row['total_rooms'] ?>
                    </td>

                    <td>
                        <?= number_format((float)$row['min_price']) ?> VNĐ
                    </td>

                    <td>
                        <?= number_format((float)$row['max_price']) ?> VNĐ
                    </td>

                    <td>
                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>

                    <td>
                        <a
                            href="edit.php?id=<?= $row['hotel_id'] ?>"
                            class="btn-edit">
                            Sửa
                        </a>

                        <a
                            href="delete.php?id=<?= $row['hotel_id'] ?>"
                            class="btn-delete"
                            onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                            Xóa
                        </a>

                        <a
                            href="view.php?id=<?= $row['hotel_id'] ?>&from=my"
                            class="btn-view">
                            Xem chi tiết
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>