<?php

session_start();
include '../../config/database.php';

$sql = "SELECT * FROM events ORDER BY event_id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý Sự kiện</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Segoe UI',sans-serif;
            background:#eef2f7;
            padding:30px;
        }

        .container{
            width:95%;
            margin:auto;
        }

        h2{
            color:#2c3e50;
            margin-bottom:25px;
            font-size:35px;
        }

        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
        }

        .btn{
            padding:12px 20px;
            border-radius:10px;
            text-decoration:none;
            color:white;
            font-weight:600;
            transition:.3s;
            display:inline-block;
        }

        .btn:hover{
            transform:translateY(-2px);
        }

        .btn-dashboard{
            background:linear-gradient(135deg,#007bff,#0d6efd);
        }

        .btn-add{
            background:linear-gradient(135deg,#28a745,#20c997);
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 8px 25px rgba(0,0,0,.08);
        }

        table th{
            background:linear-gradient(135deg,#17a2b8,#0d6efd);
            color:white;
            padding:18px;
            font-size:15px;
        }

        table td{
            padding:16px;
            border-bottom:1px solid #eee;
        }

        table tr:hover{
            background:#f8fbff;
        }

        .btn-edit{
            background:#ffc107;
            color:#222;
            padding:8px 14px;
            border-radius:8px;
            text-decoration:none;
            font-weight:600;
            margin-right:5px;
        }

        .btn-edit:hover{
            background:#ffca2c;
        }

        .btn-delete{
            background:#dc3545;
            color:white;
            padding:8px 14px;
            border-radius:8px;
            text-decoration:none;
            font-weight:600;
        }

        .btn-delete:hover{
            background:#bb2d3b;
        }

        .event-date{
            font-weight:600;
            color:#0d6efd;
        }

        .location{
            color:#555;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="top-bar">
        <h2>🎉 Quản lý Sự kiện</h2>
        <div>
            <a
                href="../dashboard.php"
                class="btn btn-dashboard">
                🏠 Dashboard
            </a>

            <a
                href="add.php"
                class="btn btn-add">
                ➕ Thêm sự kiện
            </a>
        </div>
    </div>

    <table>

        <tr>
            <th>ID</th>
            <th>Tên sự kiện</th>
            <th>Ngày tổ chức</th>
            <th>Địa điểm</th>
            <th>Thao tác</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td>
                    <?= $row['event_id'] ?>
                </td>

                <td>
                    <?= $row['event_name'] ?>
                </td>

                <td class="event-date">
                    <?= date('d/m/Y', strtotime($row['event_date'])) ?>
                </td>

                <td class="location">
                    <?= $row['location'] ?>
                </td>

                <td>

                    <a
                        href="edit.php?id=<?= $row['event_id'] ?>"
                        class="btn-edit">
                        ✏️ Sửa
                    </a>

                    <a
                        href="delete.php?id=<?= $row['event_id'] ?>"
                        class="btn-delete"
                        onclick="return confirm('Bạn có chắc muốn xóa sự kiện này?')">
                        🗑 Xóa
                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>

</div>
<?php include '../../uploads/translate.php'; ?>
</body>
</html>