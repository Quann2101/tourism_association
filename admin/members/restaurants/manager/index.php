<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$keyword = "";

$where = "WHERE user_id='$user_id'";

if (isset($_GET['keyword']) && trim($_GET['keyword']) != "") {

    $keyword = mysqli_real_escape_string(
        $conn,
        trim($_GET['keyword'])
    );

    $where .= " AND(
        restaurant_name LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
        OR cuisine_type LIKE '%$keyword%'
    )";
}

$sql = "
SELECT *
FROM restaurants
$where
ORDER BY restaurant_id DESC
";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Quản lý nhà hàng</title>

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

        .page-title {
            font-size: 28px;
            font-weight: bold;
            color: #ea580c;
            margin-bottom: 25px;
        }

        .top-box {
            background: #fff;
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .search-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-group input {
            width: 320px;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .btn {
            border: none;
            padding: 13px 22px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            color: #fff;
        }

        .btn-search {
            background: #ea580c;
        }

        .btn-refresh {
            background: #6b7280;
        }

        .table-box {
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
            background: #ea580c;
            color: #fff;
            padding: 18px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:hover {
            background: #fff7ed;
        }

        .restaurant-image {
            width: 140px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }

        .status {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 30px;
            background: #22c55e;
            color: #fff;
            font-size: 13px;
        }

        .btn-update {
            background: #f59e0b;
            padding: 10px 18px;
            border-radius: 8px;
            color: #000;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-update:hover {
            background: #d97706;
        }

        .empty {
            padding: 50px;
            text-align: center;
            font-size: 18px;
            color: #888;
        }
    </style>

</head>

<body>
    <div class="top-box">
        <form method="GET">
            <div class="search-group">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên hoặc địa chỉ..."
                    value="<?= htmlspecialchars($keyword) ?>">

                <button
                    type="submit"
                    class="btn btn-search">
                    🔍 Tìm kiếm
                </button>

                <a
                    href="index.php"
                    class="btn btn-refresh">
                    🔄 Làm mới
                </a>
            </div>
        </form>

    </div>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Tên nhà hàng</th>
                <th>Ảnh</th>
                <th>Loại ẩm thực</th>
                <th>Sức chứa</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>
                            <?= $row['restaurant_id'] ?>
                        </td>

                        <td style="text-align:left;">
                            <b>
                                <?= htmlspecialchars($row['restaurant_name']) ?>
                            </b>
                        </td>

                        <td>

                            <?php

                            if (!empty($row['image'])) {

                                $image = "../../../../" . $row['image'];
                            } else {

                                $image = "../../../../assets/images/restaurants/default.jpg";
                            }

                            ?>

                            <img
                                src="<?= $image ?>"
                                class="restaurant-image">
                        </td>

                        <td>
                            <?= htmlspecialchars($row['cuisine_type']) ?>
                        </td>

                        <td>
                            <?= $row['capacity'] ?>
                        </td>

                        <td>

                            <span class="status">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>

                        </td>

                        <td>

                            <button
                                class="btn-update"
                                onclick="editRestaurant(<?= $row['restaurant_id'] ?>)">
                                ✏️ Cập nhật
                            </button>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="7" class="empty">
                        Bạn chưa có nhà hàng nào.
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <script>
        function editRestaurant(id) {

            if (window.parent && window.parent.openPage) {

                window.parent.openPage(

                    'manager/edit.php?id=' + id,
                    '🍽 Cập nhật nhà hàng'

                );
                return;
            }
            location.href = "edit.php?id=" + id;

        }
    </script>
</body>

</html>