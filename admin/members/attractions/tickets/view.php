<?php
session_start();
require_once "../../../../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

$sql = "
SELECT
t.*,
a.attraction_name
FROM attraction_tickets t
INNER JOIN attractions a
ON t.attraction_id=a.attraction_id
WHERE t.ticket_id='$id'
AND a.user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy vé.");
}

$row = mysqli_fetch_assoc($result);

if (!empty($row['image']) && file_exists("../../../../" . $row['image'])) {

    $image = "../../../../" . $row['image'];
} else {

    $image = "../../../../assets/images/no-image.png";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Thông tin vé</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: #eef2f7;
            padding: 35px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: #fff;
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }

        .title h2 {
            font-size: 28px;
            color: #0d6efd;
        }

        .content {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 35px;
        }

        .left img {
            width: 100%;
            border-radius: 18px;
            border: 1px solid #ddd;
            object-fit: cover;
        }

        .right {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .item {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 12px;
        }

        .item strong {
            display: block;
            margin-bottom: 8px;
            color: #0d6efd;
            font-size: 15px;
        }

        .status {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 30px;
            background: #28a745;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
        }

        .button-group {
            margin-top: 35px;
            display: flex;
            gap: 12px;
        }

        .btn {
            width: 130px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            color: #fff;
        }

        .btn-edit {
            background: #0d6efd;
        }

        .btn-back {
            background: #6c757d;
        }

        .btn-edit:hover {
            background: #0b5ed7;
        }

        .btn-back:hover {
            background: #5c636a;
        }

        @media(max-width:900px) {

            .content {
                grid-template-columns: 1fr;
            }

            .right {
                grid-template-columns: 1fr;
            }

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <div class="title">

                <h2>🎫 Thông tin giá vé</h2>

            </div>

            <div class="content">

                <div class="left">

                    <img src="<?= $image ?>">

                </div>

                <div class="right">
                    <div class="item">

                        <strong>Tên khu vui chơi</strong>

                        <?= htmlspecialchars($row['attraction_name']) ?>

                    </div>

                    <div class="item">

                        <strong>Tên vé</strong>

                        <?= htmlspecialchars($row['ticket_name']) ?>

                    </div>

                    <div class="item">

                        <strong>Loại vé</strong>

                        <?= htmlspecialchars($row['ticket_type']) ?>

                    </div>

                    <div class="item">

                        <strong>Giá vé</strong>

                        <?= number_format($row['price']) ?> VNĐ

                    </div>

                    <div class="item">

                        <strong>Đối tượng áp dụng</strong>

                        <?= htmlspecialchars($row['age_group']) ?>

                    </div>

                    <div class="item">

                        <strong>Thời gian áp dụng</strong>

                        <?= htmlspecialchars($row['valid_time']) ?>

                    </div>

                    <div class="item">

                        <strong>Trạng thái</strong>

                        <span class="status">

                            <?= htmlspecialchars($row['status']) ?>

                        </span>

                    </div>

                    <div class="item">

                        <strong>Ngày tạo</strong>

                        <?= date("d/m/Y H:i", strtotime($row['created_at'])) ?>

                    </div>

                </div>

            </div>

            <div class="button-group">

                <a
                    href="edit.php?id=<?= $row['ticket_id'] ?>"
                    class="btn btn-edit">
                    ✏ Cập nhật
                </a>

                <a
                    href="index.php?attraction_id=<?= $row['attraction_id'] ?>"
                    class="btn btn-back">
                    ⬅ Quay lại
                </a>

            </div>

        </div>

    </div>
</body>

</html>