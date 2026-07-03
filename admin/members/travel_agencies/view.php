<?php

require_once '../../../config/database.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM travel_agencies WHERE agency_id='$id'"
);

$row = mysqli_fetch_assoc($result);
$success = false;

if (isset($_POST['book'])) {
    $success = true;
}

?>
<?php
if (!empty($row['image'])) {
    $image = "../../../" . $row['image'];
} else {
    if ($row['agency_name'] == "Vietravel Phú Thọ") {

        $image = "../../../assets/images/travel_agencies/vietravel.webp";
    } elseif ($row['agency_name'] == "Saigontourist Phú Thọ") {

        $image = "../../../assets/images/travel_agencies/saigontourist.jfif";
    } elseif ($row['agency_name'] == "Hùng Vương Travel") {

        $image = "../../../assets/images/travel_agencies/hungvuongtravel.png";
    } elseif ($row['agency_name'] == "TravelViet") {

        $image = "../../../assets/images/travel_agencies/travelviet.webp";
    } else {

        $image = "../../../assets/images/travel_agencies/default.png";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $row['agency_name'] ?></title>
    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6f9;
            margin: 0;
        }

        .banner img {
            width: 100%;
            height: 450px;
            object-fit: cover;
        }

        .container {
            width: 90%;
            margin: auto;
            margin-top: -70px;
            position: relative;
        }

        .main-card {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        .content {
            display: flex;
            gap: 35px;
            margin-top: 30px;
        }

        .left-side {
            flex: 2;
        }

        .right-side {
            flex: 1;
        }

        .title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .title h1 {
            font-size: 40px;
            color: #28a745;
        }

        .section {
            margin-top: 30px;
        }

        .section h2 {
            margin-bottom: 15px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 12px;
        }

        .booking-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
        }

        .booking-box input,
        .booking-box select {
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .booking-btn {
            width: 100%;
            padding: 14px;
            border: none;
            background: #28a745;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        .booking-btn:hover {
            background: #1e7e34;
        }

        .success-msg {
            background: #d4edda;
            padding: 12px;
            border-radius: 10px;
            color: #155724;
            margin-bottom: 15px;
            font-weight: bold;
        }

        iframe {
            width: 100%;
            height: 350px;
            border: none;
            border-radius: 15px;
            margin-top: 15px;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }

        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        .skiptranslate {
            display: none !important;
        }
    </style>
</head>

<body>

    <div class="banner">
        <img src="<?= $image ?>">
    </div>

    <div class="container">
        <div class="main-card">
            <div class="title">
                🚌
                <h1><?= $row['agency_name'] ?></h1>
            </div>

            <div class="content">
                <div class="left-side">
                    <div class="section">
                        <h2>Thông tin công ty</h2>
                        <div class="info-grid">
                            <div class="item">
                                📍 <?= $row['address'] ?>
                            </div>

                            <div class="item">
                                📞 <?= $row['phone'] ?>
                            </div>

                            <div class="item">
                                📧 <?= $row['email'] ?>
                            </div>

                            <div class="item">
                                🌐 <?= $row['website'] ?>
                            </div>

                            <div class="item">
                                👨‍💼 <?= $row['representative'] ?>
                            </div>

                            <div class="item">
                                📄 <?= $row['license_number'] ?>
                            </div>

                            <div class="item">
                                🧭 <?= $row['business_type'] ?>
                            </div>

                            <div class="item">
                                📌 <?= $row['status'] ?>
                            </div>
                        </div>
                    </div>

                    <div class="section">
                        <h2>🌏 Tour nổi bật</h2>
                        <div class="item">

                            <?= $row['tours'] ?>
                        </div>
                    </div>

                    <div class="section">
                        <h2>🗺 Vị trí</h2>
                        <?php

                        if (!empty($row['map_link'])) {

                            $map = $row['map_link'];
                        } else {

                            if ($row['agency_name'] == "Vietravel Phú Thọ") {

                                $map = "https://maps.google.com/maps?q=Vietravel%20Phu%20Tho&output=embed";
                            } elseif ($row['agency_name'] == "Saigontourist Phú Thọ") {

                                $map = "https://maps.google.com/maps?q=Saigontourist%20Phu%20Tho&output=embed";
                            } elseif ($row['agency_name'] == "Hùng Vương Travel") {

                                $map = "https://maps.google.com/maps?q=Hung%20Vuong%20Travel&output=embed";
                            } elseif ($row['agency_name'] == "TravelViet") {

                                $map = "https://maps.google.com/maps?q=TravelViet&output=embed";
                            } else {

                                $map = "https://maps.google.com/maps?q=Phu%20Tho&output=embed";
                            }
                        }
                        ?>

                        <iframe
                            src="<?= $map ?>"
                            width="100%"
                            height="350"
                            style="border:0;border-radius:15px;"
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <div class="right-side">
                    <div class="booking-box">
                        <h3>🎫 Đặt tour ngay</h3>
                        <?php if ($success) { ?>
                            <div class="success-msg">

                                ✅ Đặt tour thành công!
                            </div>
                        <?php } ?>
                        <form method="POST">
                            <input type="date" required>

                            <select>
                                <option>1 người</option>
                                <option>2 người</option>
                                <option>3 người</option>
                                <option>4 người</option>
                            </select>
                            <button
                                type="submit"
                                name="book"
                                class="booking-btn">
                                Đặt ngay
                            </button>
                        </form>
                    </div>
                    <div class="booking-box">
                        <h3>✨ Dịch vụ</h3>
                        <p>🚍 Xe du lịch</p>
                        <p>🏨 Khách sạn</p>
                        <p>🍽 Ăn uống</p>
                        <p>🎟 Vé tham quan</p>
                        <p>🧭 Hướng dẫn viên</p>
                    </div>
                </div>
            </div>

            <a href="index.php" class="back">
                ← Quay lại
            </a>
        </div>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>