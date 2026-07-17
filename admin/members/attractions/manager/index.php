<?php
session_start();
require_once "../../../../config/database.php";

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != "member"
) {
    exit("Bạn không có quyền truy cập.");
}

$user_id = (int)$_SESSION['user_id'];

$keyword = "";

$where = "WHERE user_id='$user_id'";

if (
    isset($_GET['keyword']) &&
    trim($_GET['keyword']) != ""
) {

    $keyword = mysqli_real_escape_string(
        $conn,
        trim($_GET['keyword'])
    );

    $where .= "
AND
(
attraction_name LIKE '%$keyword%'
OR address LIKE '%$keyword%'
OR attraction_type LIKE '%$keyword%'
)
";
}

$sql = "
SELECT *
FROM attractions
$where
ORDER BY attraction_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Quản lý khu vui chơi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        html,
        body {
            width: 100%;
            overflow-x: hidden;
            background: #f4f6f9;
        }

        body {
            padding: 25px;
        }

        .title {
            font-size: 30px;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 25px;
        }

        .search-box {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
        }

        .search-box form {
            display: flex;
            gap: 12px;
        }

        .search-box input {
            flex: 1;
            height: 46px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0 15px;
            font-size: 15px;
        }

        .btn {
            height: 46px;
            padding: 0 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .25s;
        }

        .btn-search {
            background: #0d6efd;
            color: #fff;
        }

        .btn-search:hover {
            background: #0b5ed7;
        }

        .btn-refresh {
            background: #6c757d;
            color: #fff;
        }

        .btn-refresh:hover {
            background: #5a6268;
        }

        .table-box {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            background: #0d6efd;
            color: #fff;
            padding: 14px 8px;
            font-size: 15px;
            font-weight: 600;
        }

        td {
            padding: 12px 8px;
            border-bottom: 1px solid #ececec;
            text-align: center;
            vertical-align: middle;
            font-size: 14px;
            word-wrap: break-word;
        }

        tr:hover {
            background: #f7fbff;
        }

        .attraction-img {
            width: 90px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* ===== Cột ID ===== */
        th:nth-child(1),
        td:nth-child(1) {
            width: 45px;
            min-width: 45px;
            max-width: 45px;
            padding: 10px 4px;
        }

        /* ===== Ảnh ===== */
        th:nth-child(2),
        td:nth-child(2) {
            width: 95px;
        }

        /* ===== Tên khu vui chơi ===== */
        th:nth-child(3),
        td:nth-child(3) {
            width: 220px;
            text-align: left;
        }

        /* ===== Loại hình ===== */
        th:nth-child(4),
        td:nth-child(4) {
            width: 120px;
        }

        /* ===== Giờ mở - đóng ===== */
        th:nth-child(5),
        td:nth-child(5),
        th:nth-child(6),
        td:nth-child(6) {
            width: 75px;
        }

        /* ===== Sức chứa ===== */
        th:nth-child(7),
        td:nth-child(7) {
            width: 90px;
        }

        /* ===== Giá vé ===== */
        th:nth-child(8),
        td:nth-child(8),
        th:nth-child(9),
        td:nth-child(9) {
            width: 100px;
        }

        /* ===== Trạng thái ===== */
        th:nth-child(10),
        td:nth-child(10) {
            width: 100px;
        }

        /* ===== Thao tác ===== */
        th:nth-child(11),
        td:nth-child(11) {
            width: 130px;
        }

        td b {
            font-size: 18px;
            color: #222;
            display: block;
            margin-bottom: 4px;
        }

        td small {
            color: #777;
            font-size: 13px;
            line-height: 18px;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 30px;
            color: #fff;
            font-size: 13px;
            font-weight: bold;
        }

        .success {
            background: #198754;
        }

        .warning {
            background: #ffc107;
            color: #000;
        }

        .danger {
            background: #dc3545;
        }

        .btn-edit,
        .btn-view {
            display: block;
            width: 110px;
            margin: 4px auto;
            padding: 8px 0;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .25s;
        }

        .btn-edit {
            background: #0d6efd;
        }

        .btn-edit:hover {
            background: #0b5ed7;
        }

        .btn-view {
            background: #198754;
        }

        .btn-view:hover {
            background: #157347;
        }

        .empty {
            padding: 45px;
            font-size: 18px;
            color: #777;
            text-align: center;
        }

        @media(max-width:1200px) {

            body {
                padding: 15px;
            }

            .search-box form {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .table-box {
                overflow-x: auto;
            }

            table {
                min-width: 1150px;
            }

        }
    </style>

</head>

<body>

    <div class="title">

        🎡 Quản lý khu vui chơi

    </div>

    <div class="search-box">

        <form method="GET">

            <input
                type="text"
                name="keyword"
                placeholder="Tìm theo tên khu vui chơi, địa chỉ hoặc loại hình..."
                value="<?= htmlspecialchars($keyword) ?>">

            <button
                type="submit"
                class="btn btn-search">

                🔍 Tìm kiếm

            </button>

            <a
                href="index.php"
                class="btn btn-refresh">

                ↻ Làm mới

            </a>

        </form>

    </div>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên khu vui chơi</th>
                <th>Loại hình</th>
                <th>Giờ mở</th>
                <th>Giờ đóng</th>
                <th>Sức chứa</th>
                <th>Vé người lớn</th>
                <th>Vé trẻ em</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>

            </tr>
            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>

                            <?= $row['attraction_id'] ?>

                        </td>

                        <td>

                            <?php

                            if (!empty($row['image'])) {

                                $image = "../../../../" . $row['image'];
                            } else {

                                $image = "../../../../uploads/no-image.png";
                            }

                            ?>

                            <img
                                src="<?= $image ?>"
                                class="attraction-img">

                        </td>

                        <td style="text-align:left;">

                            <b>

                                <?= htmlspecialchars($row['attraction_name']) ?>

                            </b>

                            <br>

                            <small style="color:#777;">

                                <?= htmlspecialchars($row['address']) ?>

                            </small>

                        </td>

                        <td>

                            <?= htmlspecialchars($row['attraction_type']) ?>

                        </td>

                        <td>

                            <?php

                            if (!empty($row['open_time'])) {

                                echo date("H:i", strtotime($row['open_time']));
                            } else {

                                echo "-";
                            }

                            ?>

                        </td>

                        <td>

                            <?php

                            if (!empty($row['close_time'])) {

                                echo date("H:i", strtotime($row['close_time']));
                            } else {

                                echo "-";
                            }

                            ?>

                        </td>

                        <td>

                            <?= number_format($row['capacity']) ?>

                            Người

                        </td>

                        <td>

                            <?php

                            if ($row['adult_ticket'] > 0) {

                                echo number_format($row['adult_ticket']) . " VNĐ";
                            } else {

                                echo "-";
                            }

                            ?>

                        </td>

                        <td>

                            <?php

                            if ($row['child_ticket'] > 0) {

                                echo number_format($row['child_ticket']) . " VNĐ";
                            } else {

                                echo "-";
                            }

                            ?>

                        </td>

                        <td>

                            <?php

                            if ($row['status'] == "approved") {

                            ?>

                                <span class="badge success">
                                    Đã duyệt

                                </span>

                            <?php

                            } elseif ($row['status'] == "pending") {

                            ?>

                                <span class="badge warning">
                                    Chờ duyệt
                                </span>

                            <?php

                            } else {

                            ?>

                                <span class="badge danger">
                                    Từ chối
                                </span>

                            <?php } ?>

                        </td>

                        <td>

                            <a
                                href="edit.php?id=<?= $row['attraction_id'] ?>"
                                class="btn-edit">
                                ✏️ Cập nhật
                            </a>

                            <a
                                href="view.php?id=<?= $row['attraction_id'] ?>"
                                class="btn-view">
                                👁 Xem
                            </a>

                        </td>

                    </tr>

                <?php } ?>
            <?php } else { ?>

                <tr>

                    <td
                        colspan="11"
                        class="empty">
                        Bạn chưa có khu vui chơi nào.
                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>