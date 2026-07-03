<?php
session_start();
require_once '../../../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    (
        $_SESSION['role'] != 'admin' &&
        $_SESSION['role'] != 'member'
    )
) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $map_link = $_POST['map_link'];
    $hotel_name = $_POST['hotel_name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $star_rating = $_POST['star_rating'];
    $total_rooms = $_POST['total_rooms'];
    $min_price = $_POST['min_price'];
    $max_price = $_POST['max_price'];
    $checkin_time = $_POST['checkin_time'];
    $checkout_time = $_POST['checkout_time'];
    $status = $_POST['status'];

    // ================= UPLOAD ẢNH =================

    $image = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $folder = "../../../uploads/hotels/";

        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        $allow = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allow)) {

            $filename = "hotel_" . time() . rand(1000, 9999) . "." . $ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $folder . $filename
            );

            $image = "uploads/hotels/" . $filename;
        }
    }

    // ==============================================

    mysqli_query($conn, "
        INSERT INTO hotels(
            user_id,
            image,
            hotel_name,
            address,
            phone,
            email,
            star_rating,
            total_rooms,
            min_price,
            max_price,
            checkin_time,
            checkout_time,
            map_link,
            status
        )
        VALUES(
            '$user_id',
            '$image',
            '$hotel_name',
            '$address',
            '$phone',
            '$email',
            '$star_rating',
            '$total_rooms',
            '$min_price',
            '$max_price',
            '$checkin_time',
            '$checkout_time',
            '$map_link',
            '$status'
        )
    ");

    header("Location: my_hotel.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Thêm Khách sạn</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #007bff;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
        }

        .btn-save {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            margin-left: 10px;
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

    <div class="container">

        <h2>🏨 Thêm Khách sạn</h2>

        <p class="subtitle">
            Quản lý thông tin khách sạn trong hệ thống
        </p>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên khách sạn</label>
                <input type="text" name="hotel_name" required>
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <input type="text" name="address">
            </div>

            <div class="form-group">
                <label>Google Map (Embed)</label>
                <textarea
                    name="map_link"
                    rows="4"
                    placeholder="Dán link Google Maps Embed"></textarea>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="phone">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="form-group">
                <label>Ảnh khách sạn</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="form-group">
                <label>Số sao</label>
                <input type="number" name="star_rating" min="1" max="5">
            </div>

            <div class="form-group">
                <label>Tổng số phòng</label>
                <input type="number" name="total_rooms">
            </div>

            <div class="form-group">
                <label>Giá thấp nhất (VNĐ)</label>
                <input type="number" name="min_price">
            </div>

            <div class="form-group">
                <label>Giá cao nhất (VNĐ)</label>
                <input type="number" name="max_price">
            </div>

            <div class="form-group">
                <label>Giờ Check In</label>
                <input type="time" name="checkin_time">
            </div>

            <div class="form-group">
                <label>Giờ Check Out</label>
                <input type="time" name="checkout_time">
            </div>

            <div class="form-group">
                <label>Trạng thái</label>

                <select name="status">
                    <option value="Hoạt động">Hoạt động</option>
                    <option value="Tạm ngưng">Tạm ngưng</option>
                </select>

            </div>

            <button type="submit" name="submit" class="btn-save">
                💾 Lưu Khách sạn
            </button>

            <?php
            $back = ($_SESSION['role'] == 'admin')
                ? "index.php"
                : "my_hotel.php";
            ?>

            <a href="<?= $back ?>" class="btn-back">
                ← Quay lại
            </a>
        </form>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>