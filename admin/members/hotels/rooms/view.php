<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Không tìm thấy phòng.");
}

$id = (int)$_GET['id'];

$sql = mysqli_query($conn, "
SELECT *
FROM hotel_rooms
WHERE room_id='$id'
");

if (mysqli_num_rows($sql) == 0) {
    die("Phòng không tồn tại.");
}

$row = mysqli_fetch_assoc($sql);

if (!empty($row['image'])) {
    $image = "../../../../" . $row['image'];
} else {
    $image = "../../../../assets/images/rooms/default.jpg";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Chi tiết phòng</title>

    <style>
        body {
            background: #eef2f7;
            font-family: Segoe UI;
            padding: 30px;
        }

        .box {

            max-width: 900px;
            margin: auto;
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);

        }

        img {

            width: 100%;
            max-width: 450px;
            border-radius: 12px;
            margin-bottom: 25px;

        }

        table {

            width: 100%;
            border-collapse: collapse;

        }

        td {

            padding: 14px;
            border-bottom: 1px solid #eee;

        }

        .title {

            width: 220px;
            font-weight: bold;
            background: #f8f8f8;

        }

        .btn {

            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;

        }

        .back {

            background: #6c757d;

        }

        .edit {

            background: #ffc107;
            color: #000;

        }
    </style>

</head>

<body>

    <div class="box">

        <h2><?= htmlspecialchars($row['room_name']) ?></h2>

        <br>

        <img src="<?= $image ?>">

        <table>

            <tr>
                <td class="title">Tên phòng</td>
                <td><?= htmlspecialchars($row['room_name']) ?></td>
            </tr>

            <tr>
                <td class="title">Loại phòng</td>
                <td><?= htmlspecialchars($row['room_type']) ?></td>
            </tr>

            <tr>
                <td class="title">Giá</td>
                <td><?= number_format($row['room_price']) ?> VNĐ</td>
            </tr>

            <tr>
                <td class="title">Sức chứa</td>
                <td><?= $row['capacity'] ?> người</td>
            </tr>

            <tr>
                <td class="title">Diện tích</td>
                <td><?= $row['room_area'] ?> m²</td>
            </tr>

            <tr>
                <td class="title">Số lượng</td>
                <td><?= $row['quantity'] ?></td>
            </tr>

            <tr>
                <td class="title">Mô tả</td>
                <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
            </tr>

            <tr>
                <td class="title">Trạng thái</td>
                <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>

        </table>

        <a href="index.php" class="btn back">Quay lại</a>

        <a href="edit.php?id=<?= $row['room_id'] ?>" class="btn edit">Sửa</a>

    </div>

</body>

</html>