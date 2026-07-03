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
    FROM restaurants
    WHERE user_id='$user_id'
    AND (
        restaurant_name LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
        OR cuisine_type LIKE '%$keyword%'
    )
    ";
} else {

    $sql = "
    SELECT *
    FROM restaurants
    WHERE user_id='$user_id'
    ";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Nhà hàng của tôi</title>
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

        h2 {
            color: #2c3e50;
            margin: 0;
            font-size: 36px;
            font-weight: 700;
            white-space: nowrap;
        }

        /*TOP BAR*/
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: nowrap;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            flex-shrink: 0;
        }

        /*BUTTON*/
        .btn {
            padding: 12px 22px;
            border-radius: 12px;
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            transition: .3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
            white-space: nowrap;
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

        .btn-edit {
            display: inline-block;
            background: #ffc107;
            color: #222;
            padding: 10px 16px;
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
            background: #dc3545;
            color: white;
            padding: 10px 16px;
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
            background: linear-gradient(135deg, #17a2b8, #0d6efd);
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-view:hover {
            transform: translateY(-2px);
        }

        /*SEARCH*/
        .search-box {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            justify-content: center;
        }

        .search-box input {
            width: 320px;
            padding: 12px 16px;
            border: none;
            border-radius: 12px;
            background: #fff;
            outline: none;
            font-size: 14px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .search-box input:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(253, 126, 20, .18);
        }

        .search-box button {
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #fd7e14, #ff8f00);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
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
            transition: .3s;
            white-space: nowrap;
        }

        .btn-refresh:hover {
            background: #545b62;
            transform: translateY(-2px);
        }

        /*TABLE*/
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        table th {
            background: linear-gradient(135deg, #fd7e14, #ff8f00);
            color: white;
            padding: 18px;
            font-size: 15px;
            text-align: center;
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
            background: #fff8f2;
        }

        table img {
            width: 170px;
            height: 110px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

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

        td:last-child {
            white-space: nowrap;
        }

        /*COLUMN*/
        th:nth-child(1),
        td:nth-child(1) {
            width: 70px;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 180px;
        }

        th:nth-child(3),
        td:nth-child(3) {
            width: 280px;
            text-align: left;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 180px;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 120px;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 140px;
        }

        th:nth-child(7),
        td:nth-child(7) {
            width: 280px;
        }

        /*GOOGLE*/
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
            <h2>🍽 Nhà hàng của tôi</h2>

            <form method="GET" class="search-box">
                <input
                    type="text"
                    name="keyword"
                    placeholder="🔍 Tìm nhà hàng..."
                    value="<?= htmlspecialchars($keyword) ?>">

                <button type="submit">
                    🔍 Tìm kiếm
                </button>

                <a href="my_restaurant.php" class="btn-refresh">
                    ↻ Làm mới
                </a>
            </form>

            <div class="action-buttons">

                <a href="add.php" class="btn btn-add">
                    + Thêm nhà hàng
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
                <th>Tên nhà hàng</th>
                <th>Ẩm thực</th>
                <th>Sức chứa</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['restaurant_id'] ?></td>
                    <td>
                        <?php
                        if (!empty($row['image'])) {
                            $image = "../../../" . $row['image'];
                        } else {
                            $image = "../../../assets/images/restaurants/default.jpg";
                        }

                        ?>

                        <img
                            src="<?= $image ?>"
                            width="120"
                            height="80"
                            style="object-fit:cover;border-radius:8px;">
                    </td>

                    <td>
                        <a href="view.php?id=<?= $row['restaurant_id'] ?>&from=my">
                            <?= htmlspecialchars($row['restaurant_name']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($row['cuisine_type']) ?></td>
                    <td><?= $row['capacity'] ?></td>

                    <td>
                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>

                    <td>
                        <a
                            href="edit.php?id=<?= $row['restaurant_id'] ?>"
                            class="btn-edit">
                            Sửa
                        </a>

                        <a
                            href="delete.php?id=<?= $row['restaurant_id'] ?>"
                            class="btn-delete"
                            onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                            Xóa
                        </a>

                        <a
                            href="view.php?id=<?= $row['restaurant_id'] ?>&from=my"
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