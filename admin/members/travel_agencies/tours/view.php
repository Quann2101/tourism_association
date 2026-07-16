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
SELECT tt.*,ta.agency_name
FROM travel_tours tt
INNER JOIN travel_agencies ta
ON tt.agency_id=ta.agency_id
WHERE tt.tour_id='$id'
AND ta.user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy tour.");
}

$row = mysqli_fetch_assoc($result);

$image = "../../../../assets/images/no-image.png";

if (!empty($row['image']) && file_exists("../../../../" . $row['image'])) {
    $image = "../../../../" . $row['image'];
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thông tin tour</title>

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
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .card h2 {
            color: #0d6efd;
            margin-bottom: 30px;
        }

        .top {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 35px;
            margin-bottom: 30px;
        }

        .image img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-radius: 15px;
            border: 1px solid #ddd;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .item {
            background: #f8f9fb;
            padding: 15px;
            border-radius: 12px;
        }

        .item label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #777;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .item span {
            font-size: 16px;
            font-weight: 600;
            color: #222;
            word-break: break-word;
        }

        .full {
            margin-top: 18px;
            background: #f8f9fb;
            padding: 20px;
            border-radius: 12px;
        }

        .full label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #777;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .full div {
            line-height: 1.8;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .status {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 20px;
            background: #28a745;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
        }

        @media(max-width:900px) {

            .top {
                grid-template-columns: 1fr;
            }

            .info {
                grid-template-columns: 1fr;
            }

            body {
                padding: 20px;
            }

        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <h2>👁️ Thông tin tour du lịch</h2>
            <div class="top">

                <div class="image">
                    <img src="<?= $image ?>">
                </div>
                <div class="info">
                    <div class="item">
                        <label>Tên tour</label>
                        <span><?= htmlspecialchars($row['tour_name']) ?></span>
                    </div>

                    <div class="item">
                        <label>Công ty</label>
                        <span><?= htmlspecialchars($row['agency_name']) ?></span>
                    </div>

                    <div class="item">
                        <label>Điểm đến</label>
                        <span><?= htmlspecialchars($row['destination']) ?></span>
                    </div>

                    <div class="item">
                        <label>Nơi khởi hành</label>
                        <span><?= htmlspecialchars($row['departure_place']) ?></span>
                    </div>

                    <div class="item">
                        <label>Thời gian</label>
                        <span><?= htmlspecialchars($row['duration']) ?></span>
                    </div>

                    <div class="item">
                        <label>Phương tiện</label>
                        <span><?= htmlspecialchars($row['transport']) ?></span>
                    </div>

                    <div class="item">
                        <label>Giá tour</label>
                        <span><?= number_format($row['price']) ?> VNĐ</span>
                    </div>

                    <div class="item">
                        <label>Số khách tối đa</label>
                        <span><?= $row['max_people'] ?> người</span>
                    </div>

                    <div class="item">
                        <label>Ngày khởi hành</label>
                        <span><?= date("d/m/Y", strtotime($row['departure_date'])) ?></span>
                    </div>

                    <div class="item">
                        <label>Trạng thái</label>
                        <span class="status"><?= htmlspecialchars($row['status']) ?></span>
                    </div>

                </div>

            </div>

            <div class="full">
                <label>Mô tả tour</label>
                <div><?= nl2br(htmlspecialchars($row['description'])) ?></div>
            </div>

            <div style="margin-top:30px;display:flex;gap:12px;">
                <a
                    href="index.php"
                    style="
                    display:inline-flex;
                    align-items:center;
                    justify-content:center;
                    width:120px;
                    height:42px;
                    background:#6c757d;
                    color:#fff;
                    text-decoration:none;
                    border-radius:8px;
                    font-weight:600;
                    ">
                    ⬅ Quay lại
                </a>
            </div>
        </div>
    </div>
</body>

</html>