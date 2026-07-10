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

    $restaurant_name = mysqli_real_escape_string($conn, $_POST['restaurant_name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $map_link = mysqli_real_escape_string($conn, $_POST['map_link']);
    $cuisine_type = mysqli_real_escape_string($conn, $_POST['cuisine_type']);
    $capacity = (int)$_POST['capacity'];
    $menu = mysqli_real_escape_string($conn, $_POST['menu']);
    $set_menu = mysqli_real_escape_string($conn, $_POST['set_menu']);
    $deposit_policy = mysqli_real_escape_string($conn, $_POST['deposit_policy']);
    $cancellation_policy = mysqli_real_escape_string($conn, $_POST['cancellation_policy']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    /* Upload ảnh */

    $image = "";

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {

        $folder = "../../../uploads/restaurants/";

        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $ext = strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );

        $allow = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allow)) {

            $filename =
                "restaurant_" .
                time() .
                rand(1000, 9999) .
                "." .
                $ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $folder . $filename
            );

            $image = "uploads/restaurants/" . $filename;
        }
    }

    mysqli_query(
        $conn,
        "INSERT INTO restaurants(
            user_id,
            image,
            map_link,
            restaurant_name,
            address,
            phone,
            email,
            cuisine_type,
            capacity,
            menu,
            set_menu,
            deposit_policy,
            cancellation_policy,
            status
        )
        VALUES(
            '$user_id',
            '$image',
            '$map_link',
            '$restaurant_name',
            '$address',
            '$phone',
            '$email',
            '$cuisine_type',
            '$capacity',
            '$menu',
            '$set_menu',
            '$deposit_policy',
            '$cancellation_policy',
            '$status'
        )"
    );

    if ($_SESSION['role'] == 'admin') {

        header("Location: /tourism_association/admin/members/restaurants/index.php");
    } else {

        header("Location: /tourism_association/admin/members/restaurants/my_restaurant.php");
    }

    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Thêm Nhà hàng</title>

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
            color: #fd7e14;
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
            border-color: #fd7e14;
            box-shadow: 0 0 8px rgba(253, 126, 20, 0.2);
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
        <h2>🍽 Thêm Nhà hàng</h2>
        <form method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label>Tên nhà hàng</label>
                <input type="text" name="restaurant_name" required>
            </div>

            <div class="form-group">
                <label>Ảnh nhà hàng</label>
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
                <label>Loại hình ẩm thực</label>
                <input type="text" name="cuisine_type">
            </div>

            <div class="form-group">
                <label>Sức chứa</label>
                <input type="number" name="capacity">
            </div>

            <div class="form-group">
                <label>Menu</label>
                <textarea name="menu"></textarea>
            </div>

            <div class="form-group">
                <label>Set Menu</label>
                <textarea name="set_menu"></textarea>
            </div>

            <div class="form-group">
                <label>Chính sách đặt cọc</label>
                <textarea name="deposit_policy"></textarea>
            </div>

            <div class="form-group">
                <label>Chính sách hủy</label>
                <textarea name="cancellation_policy"></textarea>
            </div>

            <div class="form-group">
                <label>Trạng thái</label>

                <select name="status">
                    <option value="Hoạt động">Hoạt động</option>
                    <option value="Tạm ngưng">Tạm ngưng</option>
                </select>

            </div>

            <button
                type="submit"
                name="submit"
                class="btn-save">
                💾 Lưu Nhà hàng
            </button>

            <a
                href="<?= ($_SESSION['role'] == "admin") ? "index.php" : "my_restaurant.php"; ?>"
                class="btn-back">
                Quay lại
            </a>
        </form>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>