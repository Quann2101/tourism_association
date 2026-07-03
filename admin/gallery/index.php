<?php

session_start();
require_once '../../config/database.php';

$where = "";

if (
    isset($_GET['category']) &&
    $_GET['category'] != ""
) {

    $category = $_GET['category'];

    $where = "WHERE category='$category'";
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM gallery
     $where
     ORDER BY gallery_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Quản lý Thư viện ảnh</title>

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
        }

        .top-actions {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 18px;
            text-decoration: none;
            color: white;
            border-radius: 10px;
            font-weight: 600;
            transition: .3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .add {
            background: linear-gradient(135deg,
                    #28a745,
                    #20c997);
        }

        .dashboard {
            background: linear-gradient(135deg,
                    #0d6efd,
                    #3d8bfd);
        }

        .edit {
            background: #ffc107;
            color: #222;
            padding: 8px 14px;
            border-radius: 8px;
        }

        .delete {
            background: #dc3545;
            padding: 8px 14px;
            border-radius: 8px;
        }

        .filter-box {
            margin-bottom: 20px;
        }

        .filter-box select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            min-width: 220px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        th {
            background: linear-gradient(135deg,
                    #17a2b8,
                    #0d6efd);
            color: white;
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        tr:hover {
            background: #f8fbff;
        }

        img {
            width: 140px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        .category-badge {
            padding: 8px 14px;
            border-radius: 30px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .cat-tour {
            background: #0d6efd;
        }

        .cat-festival {
            background: #dc3545;
        }

        .cat-food {
            background: #fd7e14;
        }

        .cat-culture {
            background: #198754;
        }

        .cat-default {
            background: #6c757d;
        }

        .action-cell {
            white-space: nowrap;
        }
    </style>

</head>

<body>

    <div class="container">
        <h2>Quản lý Thư viện ảnh</h2>
        <div class="top-actions">
            <a
                href="../dashboard.php"
                class="btn dashboard">
                🏠 Dashboard
            </a>

            <a
                href="add.php"
                class="btn add">

                ➕ Thêm ảnh
            </a>

        </div>

        <div class="filter-box">
            <form method="GET">
                <select
                    name="category"
                    onchange="this.form.submit()">

                    <option value="">
                        Tất cả danh mục
                    </option>

                    <option
                        value="Du lịch"
                        <?= (isset($_GET['category']) && $_GET['category'] == "Du lịch") ? 'selected' : '' ?>>
                        Du lịch
                    </option>

                    <option
                        value="Lễ hội"
                        <?= (isset($_GET['category']) && $_GET['category'] == "Lễ hội") ? 'selected' : '' ?>>
                        Lễ hội
                    </option>

                    <option
                        value="Ẩm thực"
                        <?= (isset($_GET['category']) && $_GET['category'] == "Ẩm thực") ? 'selected' : '' ?>>
                        Ẩm thực
                    </option>

                    <option
                        value="Văn hóa"
                        <?= (isset($_GET['category']) && $_GET['category'] == "Văn hóa") ? 'selected' : '' ?>>
                        Văn hóa
                    </option>
                </select>
            </form>
        </div>
        <table>
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tiêu đề</th>
                <th>Danh mục</th>
                <th>Ngày tạo</th>
                <th>Thao tác</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <?php
                $categoryClass = "cat-default";
                if ($row['category'] == "Du lịch") {
                    $categoryClass = "cat-tour";
                } elseif ($row['category'] == "Lễ hội") {
                    $categoryClass = "cat-festival";
                } elseif ($row['category'] == "Ẩm thực") {
                    $categoryClass = "cat-food";
                } elseif ($row['category'] == "Văn hóa") {
                    $categoryClass = "cat-culture";
                }

                ?>

                <tr>
                    <td>
                        <?= $row['gallery_id'] ?>
                    </td>

                    <td>
                        <img
                            src="<?= $row['image'] ?>">
                    </td>

                    <td>
                        <?= $row['title'] ?>
                    </td>

                    <td>
                        <span class="category-badge <?= $categoryClass ?>">
                            <?= $row['category'] ?>
                        </span>
                    </td>

                    <td>
                        <?= date(
                            "d/m/Y",
                            strtotime($row['created_at'])
                        ) ?>
                    </td>

                    <td class="action-cell">
                        <a
                            href="edit.php?id=<?= $row['gallery_id'] ?>"
                            class="btn edit">
                            ✏️ Sửa
                        </a>

                        <a
                            href="delete.php?id=<?= $row['gallery_id'] ?>"
                            class="btn delete"
                            onclick="return confirm('Bạn có chắc muốn xóa ảnh này?')">
                            🗑 Xóa
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>

</html>