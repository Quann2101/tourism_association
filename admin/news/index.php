<?php

session_start();
require_once '../../config/database.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM news
     ORDER BY news_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Quản lý Tin tức</title>

    <style>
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
            margin-bottom: 20px;
        }

        .top-actions {
            margin-bottom: 25px;
        }

        .btn {
            padding: 12px 18px;
            text-decoration: none;
            color: white;
            border-radius: 10px;
            font-weight: 600;
            display: inline-block;
            transition: .3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .dashboard {
            background: #0d6efd;
        }

        .add {
            background: #198754;
            margin-left: 10px;
        }

        .edit {
            background: #ffc107;
            color: #222;
        }

        .delete {
            background: #dc3545;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        th {
            background: linear-gradient(135deg, #17a2b8, #0d6efd);
            color: white;
            padding: 16px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        tr:hover {
            background: #f8fbff;
        }

        .news-image {
            width: 140px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }

        .desc {
            max-width: 350px;
            line-height: 1.5;
            color: #555;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .date {
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>📰 Quản lý Tin tức</h2>

        <div class="top-actions">

            <a
                href="../dashboard.php"
                class="btn dashboard">
                🏠 Dashboard
            </a>

            <a
                href="add.php"
                class="btn add">
                ➕ Thêm tin tức

            </a>

        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Ngày tạo</th>
                <th>Thao tác</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td>
                        <?= $row['news_id'] ?>
                    </td>

                    <td>

                        <?php if (!empty($row['image'])) { ?>

                            <img
                                src="<?= $row['image'] ?>"
                                class="news-image">
                        <?php } else { ?>
                            Không có ảnh
                        <?php } ?>

                    </td>

                    <td>

                        <strong>
                            <?= $row['title'] ?>
                        </strong>

                    </td>

                    <td class="desc">

                        <?= mb_substr(
                            strip_tags($row['content']),
                            0,
                            100
                        ) ?>
                        ...
                    </td>

                    <td class="date">

                        <?= date(
                            'd/m/Y',
                            strtotime($row['created_at'])
                        ) ?>
                    </td>

                    <td>

                        <div class="action-buttons">
                            <a
                                href="edit.php?id=<?= $row['news_id'] ?>"
                                class="btn edit">
                                ✏️ Sửa
                            </a>

                            <a
                                href="delete.php?id=<?= $row['news_id'] ?>"
                                class="btn delete"
                                onclick="return confirm('Bạn có chắc muốn xóa tin tức này?')">
                                🗑 Xóa
                            </a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>