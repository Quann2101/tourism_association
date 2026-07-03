<?php
session_start();
require_once '../../config/database.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM tourism ORDER BY tourism_id DESC"
);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý Điểm đến Du lịch</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7fb;
            padding: 30px;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h2 {
            color: #1f2937;
        }

        .action-group {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .dashboard {
            background: #2563eb;
        }

        .add {
            background: #16a34a;
        }

        .edit {
            background: #f59e0b;
        }

        .delete {
            background: #dc2626;
        }

        .table-box {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #009688;
            color: white;
            padding: 15px;
            text-align: center;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:hover {
            background: #f8fafc;
        }

        .place-img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            background: #e0f2fe;
            color: #0369a1;
        }

        .views {
            color: #e11d48;
            font-weight: 700;
        }

        .date {
            color: #6b7280;
            font-size: 14px;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 8px;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="page-header">

            <h2>🌍 Quản lý Điểm đến Du lịch</h2>

            <div class="action-group">

                <a href="../dashboard.php"
                    class="btn dashboard">
                    🏠 Dashboard
                </a>

                <a href="add.php"
                    class="btn add">
                    ➕ Thêm điểm đến
                </a>

            </div>

        </div>

        <div class="table-box">

            <table>
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên địa điểm</th>
                    <th>Tỉnh</th>
                    <th>Danh mục</th>
                    <th>Lượt xem</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>
                            <?= $row['tourism_id'] ?>
                        </td>

                        <td>

                            <?php if (!empty($row['image'])) { ?>

                                <img
                                    src="<?= $row['image'] ?>"
                                    class="place-img">

                            <?php } ?>

                        </td>

                        <td>
                            <?= $row['name'] ?>
                        </td>

                        <td>
                            <?= $row['province'] ?>
                        </td>

                        <td>

                            <span class="badge">
                                <?= $row['category'] ?>
                            </span>

                        </td>

                        <td>

                            <span class="views">
                                👁 <?= $row['views'] ?>
                            </span>

                        </td>

                        <td>

                            <span class="date">
                                <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                            </span>

                        </td>

                        <td>

                            <div class="action-buttons">
                                <a
                                    href="edit.php?id=<?= $row['tourism_id'] ?>"
                                    class="btn edit">
                                    ✏ Sửa
                                </a>

                                <a
                                    href="delete.php?id=<?= $row['tourism_id'] ?>"
                                    class="btn delete"
                                    onclick="return confirm('Bạn có chắc muốn xóa địa điểm này?')">
                                    🗑 Xóa
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>