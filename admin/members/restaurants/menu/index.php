<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$restaurant = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT restaurant_id
FROM restaurants
WHERE user_id='$user_id'
LIMIT 1
"));

if (!$restaurant) {
    die("Bạn chưa có nhà hàng.");
}

$restaurant_id = $restaurant['restaurant_id'];

$keyword = "";

$sql = "
SELECT *
FROM restaurant_menu
WHERE restaurant_id='$restaurant_id'
";

if (isset($_GET['keyword']) && $_GET['keyword'] != "") {

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $sql = "
    SELECT *
    FROM restaurant_menu
    WHERE restaurant_id='$restaurant_id'
    AND(
        dish_name LIKE '%$keyword%'
        OR food_type LIKE '%$keyword%'
    )
    ";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <title>
        Quản lý món ăn
    </title>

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

        .container {
            max-width: 1300px;
            margin: auto;
        }

        .top-box {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
        }

        .search-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-group input {
            padding: 14px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .btn {
            padding: 13px 20px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            color: #fff;
            cursor: pointer;
        }

        .btn-search {
            background: #0d6efd;
        }

        .btn-add {
            background: #198754;
        }

        .btn-edit {
            background: #ffc107;
            color: #000;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-refresh {
            background: #6c757d;
        }

        .table-box {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0d6efd;
            color: #fff;
            padding: 16px;
        }

        td {
            padding: 16px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn-view {
            background: #17a2b8;
            color: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>

</head>

<body>
    <div class="container">
        <div class="top-box">
            <form method="GET">
                <div class="search-group">

                    <input
                        type="text"
                        name="keyword"
                        placeholder="Tìm món ăn..."
                        value="<?= htmlspecialchars($keyword) ?>">

                    <button
                        class="btn btn-search"
                        type="submit">
                        Tìm kiếm
                    </button>
                    <a
                        href="add.php"
                        class="btn btn-add">
                        + Thêm món
                    </a>

                    <button
                        type="button"
                        class="btn btn-edit"
                        onclick="editMenu()">
                        Sửa
                    </button>

                    <button
                        type="button"
                        class="btn btn-delete"
                        onclick="deleteMenu()">
                        Xóa
                    </button>

                    <a
                        href="index.php"
                        class="btn btn-refresh">
                        Làm mới
                    </a>
                </div>
            </form>

        </div>
        <div class="table-box">
            <table>
                <tr>
                    <th>
                        <input
                            type="checkbox"
                            id="checkAll">
                    </th>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên món</th>
                    <th>Loại món</th>
                    <th>Giá</th>
                    <th>Xem</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>

                            <input
                                type="checkbox"
                                class="menu-check"
                                value="<?= $row['menu_id'] ?>">
                        </td>

                        <td>
                            <?= $row['menu_id'] ?>
                        </td>

                        <td>

                            <?php

                            if (!empty($row['image'])) {

                                $image = "../../../../" . $row['image'];
                            } else {

                                $image = "../../../../assets/images/restaurants/default-food.jpg";
                            }

                            ?>

                            <img src="<?= $image ?>">

                        </td>

                        <td>
                            <?= htmlspecialchars($row['dish_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['food_type']) ?>
                        </td>

                        <td>
                            <?= number_format($row['price']) ?> VNĐ
                        </td>

                        <td>

                            <a
                                class="btn-view"
                                href="view.php?id=<?= $row['menu_id'] ?>">
                                Xem
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

    </div>
    <script>
        function getSelectedMenus() {
            let ids = [];
            document.querySelectorAll(".menu-check:checked")
                .forEach(function(item) {
                    ids.push(item.value);
                });

            return ids;

        }

        function editMenu() {
            let ids = getSelectedMenus();
            if (ids.length == 0) {
                alert("Vui lòng chọn món ăn.");
                return;
            }

            if (ids.length > 1) {
                alert("Chỉ được sửa một món.");
                return;

            }
            location.href = "edit.php?id=" + ids[0];

        }

        function deleteMenu() {
            let ids = getSelectedMenus();
            if (ids.length == 0) {
                alert("Vui lòng chọn món ăn.");
                return;

            }

            if (!confirm("Bạn chắc chắn muốn xóa?")) {
                return;
            }
            location.href = "delete.php?ids=" + ids.join(",");
        }

        document.getElementById("checkAll").onchange = function() {
            document.querySelectorAll(".menu-check")

                .forEach(function(item) {
                    item.checked = this.checked;
                }, this);
        }
    </script>
</body>

</html>