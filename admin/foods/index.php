<?php
session_start();
require_once '../../config/database.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM foods ORDER BY food_id DESC"
);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Quản lý Ẩm thực</title>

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

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 32px;
            font-weight: 700;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: .3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .add {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .dashboard {
            background: linear-gradient(135deg, #007bff, #0d6efd);
        }

        .edit {
            background: linear-gradient(135deg, #ffc107, #ff9800);
            color: #222;
            padding: 10px 16px;
            border-radius: 10px;
        }

        .delete {
            background: linear-gradient(135deg, #dc3545, #c82333);
            padding: 10px 16px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        table th {
            background: linear-gradient(135deg, #ff9800, #ff5722);
            color: white;
            padding: 18px;
            font-size: 15px;
        }

        table td {
            padding: 18px;
            border-bottom: 1px solid #edf1f5;
            vertical-align: middle;
        }

        table tr:hover {
            background: #fffaf5;
        }

        img {
            width: 150px;
            height: 95px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        .food-name {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
        }

        .province {
            display: inline-block;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: nowrap;
        }

        .top-actions {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
        }

        .desc {
            max-width: 280px;
            line-height: 1.5;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="container">

        <h2>🍜 Quản lý Ẩm thực</h2>
        <a
            href="../dashboard.php"
            class="btn dashboard">

            🏠 Quay về Dashboard

        </a>
        <br><br>

        <a href="add.php" class="btn add">
            + Thêm món ăn
        </a>

        <br><br>

        <table>

            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên</th>
                <th>Tỉnh</th>
                <th>Mô tả</th>
                <th>Thao tác</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td>
                        <?= $row['food_id'] ?>
                    </td>

                    <td>
                        <img src="<?= $row['image'] ?>">
                    </td>

                    <td>
                        <?= $row['name'] ?>
                    </td>

                    <td>
                        <?= $row['province'] ?>
                    </td>

                    <td>

                        <?= mb_substr(
                            strip_tags($row['description']),
                            0,
                            50
                        ) ?>

                        ...

                    </td>

                    <td>

                        <a
                            href="edit.php?id=<?= $row['food_id'] ?>"
                            class="btn edit">
                            Sửa
                        </a>

                        <a
                            href="delete.php?id=<?= $row['food_id'] ?>"
                            class="btn delete"
                            onclick="return confirm('Xóa món này?')">
                            Xóa
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>