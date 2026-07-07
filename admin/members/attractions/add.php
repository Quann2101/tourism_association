<?php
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

    $map_link = $_POST['map_link'];
    $user_id = $_SESSION['user_id'];
    $attraction_name = $_POST['attraction_name'];
    $address = $_POST['address'];
    $adult_ticket = $_POST['adult_ticket'];
    $child_ticket = $_POST['child_ticket'];
    $open_time = $_POST['open_time'];
    $close_time = $_POST['close_time'];
    $capacity = $_POST['capacity'];
    $attraction_type = $_POST['attraction_type'];
    $status = $_POST['status'];

    // Upload ảnh
    $image = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $target_dir = "../../../uploads/attractions/";

        // Nếu chưa có thư mục thì tạo
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Lấy phần mở rộng file
        $extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        // Chỉ cho phép các định dạng này
        $allow = array("jpg", "jpeg", "png", "gif", "webp");

        if (in_array($extension, $allow)) {

            // Đổi tên file để tránh trùng
            $image = time() . "_" . rand(1000, 9999) . "." . $extension;

            move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                $target_dir . $image
            );
        }
    }

    mysqli_query($conn, "
        INSERT INTO attractions(
            user_id,
            attraction_name,
            address,
            adult_ticket,
            child_ticket,
            open_time,
            close_time,
            capacity,
            attraction_type,
            map_link,
            image,
            status
        )
        VALUES(
            '$user_id',
            '$attraction_name',
            '$address',
            '$adult_ticket',
            '$child_ticket',
            '$open_time',
            '$close_time',
            '$capacity',
            '$attraction_type',
            '$map_link',
            '$image',
            '$status'
        )
    ");

    if ($_SESSION['role'] == "admin") {

        echo "<script>
    window.location='index.php';
    </script>";
    } else {

        echo "<script>
    window.location='my_attraction.php';
    </script>";
    }

    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Thêm Khu vui chơi</title>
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
            color: #17a2b8;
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
            border-color: #17a2b8;
            box-shadow: 0 0 8px rgba(23, 162, 184, 0.2);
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

        <h2>🎡 Thêm Khu vui chơi</h2>

        <p class="subtitle">
            Quản lý thông tin khu vui chơi trong hệ thống
        </p>

        <form method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label>Tên khu vui chơi</label>
                <input type="text" name="attraction_name" required>
            </div>

            <div class="form-group">
                <label>Ảnh khu vui chơi</label>
                <input
                    type="file"
                    name="image"
                    accept="image/*"
                    required>
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <input type="text" name="address">
            </div>
            <div class="form-group">
                <label>Link Google Maps</label>
                <textarea
                    name="map_link"
                    rows="3"
                    placeholder="Dán link Google Maps Embed vào đây"></textarea>
            </div>

            <div class="form-group">
                <label>Giá vé người lớn (VNĐ)</label>
                <input type="number" name="adult_ticket">
            </div>

            <div class="form-group">
                <label>Giá vé trẻ em (VNĐ)</label>
                <input type="number" name="child_ticket">
            </div>

            <div class="form-group">
                <label>Giờ mở cửa</label>
                <input type="time" name="open_time">
            </div>

            <div class="form-group">
                <label>Giờ đóng cửa</label>
                <input type="time" name="close_time">
            </div>

            <div class="form-group">
                <label>Công suất phục vụ tối đa</label>
                <input type="number" name="capacity">
            </div>

            <div class="form-group">
                <label>Loại hình</label>

                <select name="attraction_type">
                    <option>Công viên giải trí</option>
                    <option>Công viên nước</option>
                    <option>Khu sinh thái</option>
                    <option>Thủy cung</option>
                </select>

            </div>

            <div class="form-group">
                <label>Trạng thái</label>

                <select name="status">
                    <option value="Hoạt động">Hoạt động</option>
                    <option value="Tạm ngưng">Tạm ngưng</option>
                </select>

            </div>

            <button type="submit" name="submit" class="btn-save">
                💾 Lưu Khu vui chơi
            </button>

            <?php if ($_SESSION['role'] == "admin") { ?>

                <a href="index.php" class="btn-back">
                    ← Quay lại
                </a>
            <?php } else { ?>

                <a href="my_attraction.php" class="btn-back">
                    ← Quay lại
                </a>
            <?php } ?>
        </form>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>