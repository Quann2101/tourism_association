<?php
session_start();
require_once '../../../../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'member'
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
            hotel_name LIKE '%$keyword%'
            OR address LIKE '%$keyword%'
            OR phone LIKE '%$keyword%'
        )
    ";
}

$sql = "
SELECT *
FROM hotels
$where
ORDER BY hotel_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Quản lý khách sạn</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 25px;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #0d6efd;
        }

        .search-box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .search-box form {
            display: flex;
            gap: 12px;
        }

        .search-box input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-search {
            background: #0d6efd;
            color: #fff;
        }

        .btn-refresh {
            background: #6c757d;
            color: #fff;
        }

        .table-box {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0d6efd;
            color: #fff;
            padding: 15px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:hover {
            background: #f9fbff;
        }

        .hotel-img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .badge {
            padding: 6px 14px;
            border-radius: 30px;
            color: #fff;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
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

        .btn-edit {
            background: #0d6efd;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 5px;
        }

        .btn-view {
            background: #198754;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }

        .empty {
            padding: 40px;
            font-size: 18px;
            color: #888;
            text-align: center;
        }
    </style>

</head>

<body>

    <div class="title">

        🏨 Quản lý khách sạn

    </div>

    <div class="search-box">

        <form method="GET">

            <input
                type="text"
                name="keyword"
                placeholder="Tìm theo tên khách sạn, địa chỉ hoặc số điện thoại..."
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
                <th>Tên khách sạn</th>
                <th>Loại</th>
                <th>Số sao</th>
                <th>Số phòng</th>
                <th>Khoảng giá</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>

            </tr>
            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>
                            <?= $row['hotel_id'] ?>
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
                                class="hotel-img">

                        </td>

                        <td style="text-align:left;">

                            <b><?= htmlspecialchars($row['hotel_name']) ?></b>

                            <br>

                            <small style="color:#777;">

                                <?= htmlspecialchars($row['address']) ?>

                            </small>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['hotel_type']) ?>
                        </td>

                        <td>
                            <?php

                            for ($i = 1; $i <= $row['star_rating']; $i++) {

                                echo "⭐";
                            }

                            ?>

                        </td>

                        <td>
                            <?= number_format($row['total_rooms']) ?>
                        </td>

                        <td>

                            <?= number_format($row['min_price']) ?>
                            -
                            <?= number_format($row['max_price']) ?>
                            VNĐ
                            <?php

                            if (
                                $row['show_member_price'] == 1 &&
                                $row['member_price'] > 0
                            ) {

                            ?>
                                <br>
                                <span style="color:#dc3545;font-weight:bold;">

                                    HV:

                                    <?= number_format($row['member_price']) ?>

                                </span>

                            <?php } ?>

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
                                href="edit.php?id=<?= $row['hotel_id'] ?>"
                                class="btn-edit">
                                ✏️ Cập nhật
                            </a>

                            <a
                                href="view.php?id=<?= $row['hotel_id'] ?>"
                                class="btn-view">
                                👁 Xem
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td
                        colspan="9"
                        class="empty">
                        Bạn chưa có khách sạn nào.
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>

</html>