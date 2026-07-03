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

    $agency_name = $_POST['agency_name'];
    $address = $_POST['address'];
    $map_link = $_POST['map_link'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $website = $_POST['website'];
    $representative = $_POST['representative'];
    $license_number = $_POST['license_number'];
    $business_type = $_POST['business_type'];
    $tours = $_POST['tours'];
    $status = $_POST['status'];
    $user_id = $_SESSION['user_id'];
    $image = "";


    if (!empty($_FILES['image']['name'])) {
        $folder = "../../../uploads/travel/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $filename
        );

        $image = "uploads/travel/" . $filename;
    }

    mysqli_query($conn, "
        INSERT INTO travel_agencies(

            user_id,
            image,
            agency_name,
            address,
            map_link,
            phone,
            email,
            website,
            representative,
            license_number,
            business_type,
            tours,
            status
        )

        VALUES(
            '$user_id',
            '$image',
            '$agency_name',
            '$address',
            '$map_link',
            '$phone',
            '$email',
            '$website',
            '$representative',
            '$license_number',
            '$business_type',
            '$tours',
            '$status'
        )
    ");

    if ($_SESSION['role'] == 'admin') {
        header("Location:index.php");
    } else {
        header("Location:my_travel.php");
    }

    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Thêm Công ty Lữ hành</title>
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
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        h2 {
            text-align: center;
            color: #6f42c1;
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
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #6f42c1;
            box-shadow: 0 0 8px rgba(111, 66, 193, .2);
        }

        textarea {
            min-height: 120px;
        }

        .btn-save {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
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
        <h2>🚌 Thêm Công ty Lữ hành</h2>
        <p class="subtitle">
            Quản lý thông tin doanh nghiệp lữ hành
        </p>
        <form method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label>Tên công ty</label>
                <input type="text" name="agency_name" required>
            </div>

            <div class="form-group">
                <label>Ảnh công ty</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <input type="text" name="address">
            </div>

            <div class="form-group">
                <label>Google Maps (Embed)</label>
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
                <label>Website</label>
                <input type="text" name="website">
            </div>

            <div class="form-group">
                <label>Người đại diện</label>
                <input type="text" name="representative">
            </div>

            <div class="form-group">
                <label>Số giấy phép</label>
                <input type="text" name="license_number">
            </div>

            <div class="form-group">
                <label>Loại hình</label>
                <select name="business_type">
                    <option>Nội địa</option>
                    <option>Quốc tế</option>
                    <option>Nội địa & Quốc tế</option>
                </select>
            </div>

            <div class="form-group">
                <label>Danh sách tour</label>
                <textarea name="tours"></textarea>
            </div>

            <div class="form-group">
                <label>Trạng thái</label>
                <select name="status">
                    <option>Hoạt động</option>
                    <option>Tạm ngưng</option>
                </select>
            </div>

            <button type="submit" name="submit" class="btn-save">
                💾 Lưu Công ty
            </button>

            <?php if ($_SESSION['role'] == 'admin') { ?>
                <a href="index.php" class="btn-back">
                    ← Quay lại
                </a>
            <?php } else { ?>
                <a href="my_travel.php" class="btn-back">
                    ← Quay lại
                </a>
            <?php } ?>
        </form>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>