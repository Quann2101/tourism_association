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
    FROM travel_agencies
    WHERE user_id='$user_id'
    AND (
        agency_name LIKE '%$keyword%'
        OR business_type LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
    )
    ";
} else {

    $sql = "
    SELECT *
    FROM travel_agencies
    WHERE user_id='$user_id'
    ";
}

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Công ty lữ hành của tôi</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 {
            color: #333;
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-box input {
            width: 320px;
            padding: 12px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
        }

        .search-box button {
            padding: 12px 18px;
            border: none;
            border-radius: 10px;
            background: #6f42c1;
            color: white;
            cursor: pointer;
        }

        .btn {
            padding: 12px 18px;
            border-radius: 10px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .btn-back {
            background: #6c757d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        th {
            background: #6f42c1;
            color: white;
            padding: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .status {
            background: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 30px;
        }

        .btn-edit {
            background: #ffc107;
            color: black;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-view {
            background: #17a2b8;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>

</head>

<body>
    <div class="container">
        <div class="top-bar">
            <h2>🚌 Công ty lữ hành của tôi</h2>
            <form method="GET" class="search-box">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm công ty lữ hành..."
                    value="<?= htmlspecialchars($keyword) ?>">

                <button type="submit">
                    Tìm kiếm
                </button>
                <a
                    href="my_travel.php"
                    class="btn btn-back">
                    Làm mới
                </a>
            </form>

            <div>
                <a
                    href="add.php"
                    class="btn"
                    style="background:#28a745;">
                    + Thêm công ty
                </a>

                <a
                    href="../index.php"
                    class="btn btn-back">
                    ← Quản lý doanh nghiệp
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

                            $image = "../../../assets/images/travel_agencies/default.png";
                        }

                        ?>

                        <img
                            src="<?= $image ?>"
                            width="120"
                            height="80"
                            style="
                        object-fit:contain;
                        background:white;
                        padding:5px;
                        border-radius:8px;
                    ">
                    </td>

                    <td>
                        <a href="view.php?id=<?= $row['agency_id'] ?>">
                            <?= htmlspecialchars($row['agency_name']) ?>
                        </a>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['representative']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['business_type']) ?>
                    </td>

                    <td>
                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>

                    <td>
                        <a
                            href="edit.php?id=<?= $row['agency_id'] ?>"
                            class="btn-edit">
                            Sửa
                        </a>

                        <a
                            href="delete.php?id=<?= $row['agency_id'] ?>"
                            class="btn-delete"
                            onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                            Xóa
                        </a>

                        <a
                            href="view.php?id=<?= $row['agency_id'] ?>"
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