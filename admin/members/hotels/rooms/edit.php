<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/*==========================
LẤY DANH SÁCH KHÁCH SẠN
==========================*/

$hotelList = mysqli_query($conn, "
SELECT hotel_id, hotel_name
FROM hotels
WHERE user_id='$user_id'
ORDER BY hotel_name
");

if (mysqli_num_rows($hotelList) == 0) {
    die("Bạn chưa có khách sạn.");
}

/*==========================
LẤY THÔNG TIN PHÒNG
==========================*/

$result = mysqli_query($conn, "
SELECT *
FROM hotel_rooms
WHERE room_id='$id'
LIMIT 1
");

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy phòng.");
}

$row = mysqli_fetch_assoc($result);

/* Khách sạn cũ */

$old_hotel_id = $row['hotel_id'];

/*==========================
CẬP NHẬT
==========================*/

if (isset($_POST['save'])) {

    $hotel_id   = (int)$_POST['hotel_id'];

    $room_name  = mysqli_real_escape_string(
        $conn,
        $_POST['room_name']
    );

    $room_type  = mysqli_real_escape_string(
        $conn,
        $_POST['room_type']
    );

    $room_price = (float)$_POST['room_price'];

    $capacity   = (int)$_POST['capacity'];

    $room_area  = (int)$_POST['room_area'];

    $quantity   = (int)$_POST['quantity'];

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );

    /*==========================
    XỬ LÝ ẢNH
    ==========================*/

    $image = $row['image'];

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {

        $folder = "../../../../uploads/hotel_rooms/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        /* xóa ảnh cũ */

        if (
            !empty($row['image']) &&
            file_exists("../../../../" . $row['image'])
        ) {
            unlink("../../../../" . $row['image']);
        }

        $filename =
            time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $filename
        );

        $image = "uploads/hotel_rooms/" . $filename;
    }

    /*==========================
    UPDATE PHÒNG
    ==========================*/

    mysqli_query($conn, "
    UPDATE hotel_rooms
    SET

    hotel_id='$hotel_id',

    room_name='$room_name',

    room_type='$room_type',

    room_price='$room_price',

    capacity='$capacity',

    room_area='$room_area',

    quantity='$quantity',

    description='$description',

    image='$image',

    status='$status'

    WHERE room_id='$id'
    ");

    /*==========================
    CẬP NHẬT KHÁCH SẠN CŨ
    ==========================*/

    mysqli_query($conn, "
    UPDATE hotels
    SET

    total_rooms=(

        SELECT IFNULL(SUM(quantity),0)

        FROM hotel_rooms

        WHERE hotel_id='$old_hotel_id'

    ),

    min_price=(

        SELECT IFNULL(MIN(room_price),0)

        FROM hotel_rooms

        WHERE hotel_id='$old_hotel_id'

    ),

    max_price=(

        SELECT IFNULL(MAX(room_price),0)

        FROM hotel_rooms

        WHERE hotel_id='$old_hotel_id'

    )

    WHERE hotel_id='$old_hotel_id'
    ");

    /*==========================
    CẬP NHẬT KHÁCH SẠN MỚI
    ==========================*/

    mysqli_query($conn, "
    UPDATE hotels
    SET

    total_rooms=(
        SELECT IFNULL(SUM(quantity),0)
        FROM hotel_rooms
        WHERE hotel_id='$hotel_id'
    ),

    min_price=(
        SELECT IFNULL(MIN(room_price),0)
        FROM hotel_rooms
        WHERE hotel_id='$hotel_id'
    ),

    max_price=(

        SELECT IFNULL(MAX(room_price),0)

        FROM hotel_rooms

        WHERE hotel_id='$hotel_id'

    )

    WHERE hotel_id='$hotel_id'
    ");

    header("Location:index.php");

    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Sửa phòng</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Segoe UI;
        }

        body {
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
        }

        h2 {
            color: #0d6efd;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .row {
            display: flex;
            gap: 20px;
        }

        .col {
            flex: 1;
        }

        img {
            width: 220px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-top: 10px;
        }

        .btn {
            padding: 13px 20px;
            border: none;
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-save {
            background: #198754;
        }

        .btn-back {
            background: #6c757d;
            margin-left: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card">
            <h2>
                ✏️ Cập nhật phòng
            </h2>
            <form method="POST" enctype="multipart/form-data">
                <!-- Khách sạn -->
                <div class="form-group">

                    <label>Khách sạn</label>

                    <select name="hotel_id" required>

                        <?php
                        mysqli_data_seek($hotelList, 0);

                        while ($hotel = mysqli_fetch_assoc($hotelList)) {
                        ?>

                            <option
                                value="<?= $hotel['hotel_id'] ?>"
                                <?= $hotel['hotel_id'] == $row['hotel_id'] ? "selected" : "" ?>>

                                <?= htmlspecialchars($hotel['hotel_name']) ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- Tên phòng -->

                <div class="form-group">

                    <label>Tên phòng</label>

                    <input
                        type="text"
                        name="room_name"
                        value="<?= htmlspecialchars($row['room_name']) ?>"
                        required>

                </div>

                <!-- Loại phòng + Giá -->

                <div class="row">

                    <div class="col">

                        <div class="form-group">

                            <label>Loại phòng</label>

                            <select name="room_type">

                                <option <?= $row['room_type'] == "Phòng đơn" ? "selected" : "" ?>>
                                    Phòng đơn
                                </option>

                                <option <?= $row['room_type'] == "Phòng đôi" ? "selected" : "" ?>>
                                    Phòng đôi
                                </option>

                                <option <?= $row['room_type'] == "Phòng VIP" ? "selected" : "" ?>>
                                    Phòng VIP
                                </option>

                                <option <?= $row['room_type'] == "Family" ? "selected" : "" ?>>
                                    Family
                                </option>

                                <option <?= $row['room_type'] == "Deluxe" ? "selected" : "" ?>>
                                    Deluxe
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="col">

                        <div class="form-group">

                            <label>Giá phòng</label>

                            <input
                                type="number"
                                name="room_price"
                                value="<?= $row['room_price'] ?>"
                                required>

                        </div>

                    </div>

                </div>

                <!-- Capacity -->

                <div class="row">

                    <div class="col">

                        <div class="form-group">

                            <label>Sức chứa</label>

                            <input
                                type="number"
                                name="capacity"
                                value="<?= $row['capacity'] ?>">

                        </div>

                    </div>

                    <div class="col">

                        <div class="form-group">

                            <label>Diện tích (m²)</label>

                            <input
                                type="number"
                                name="room_area"
                                value="<?= $row['room_area'] ?>">

                        </div>

                    </div>

                    <div class="col">

                        <div class="form-group">

                            <label>Số lượng</label>

                            <input
                                type="number"
                                name="quantity"
                                value="<?= $row['quantity'] ?>">

                        </div>

                    </div>

                </div>

                <!-- Ảnh -->

                <div class="form-group">

                    <label>Ảnh phòng</label>

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        onchange="previewImage(event)">

                    <br><br>

                    <?php

                    if (!empty($row['image'])) {

                        $currentImage = "../../../../" . $row['image'];
                    } else {

                        $currentImage = "../../../../assets/images/hotel_rooms/default.jpg";
                    }

                    ?>

                    <img
                        id="preview"
                        src="<?= $currentImage ?>">

                </div>

                <!-- Mô tả -->

                <div class="form-group">

                    <label>Mô tả</label>

                    <textarea
                        name="description"><?= htmlspecialchars($row['description']) ?></textarea>

                </div>

                <!-- Trạng thái -->
                <div class="form-group">
                    <label>Trạng thái</label>

                    <select name="status">

                        <option <?= $row['status'] == "Hoạt động" ? "selected" : "" ?>>
                            Hoạt động
                        </option>

                        <option <?= $row['status'] == "Tạm dừng" ? "selected" : "" ?>>
                            Tạm dừng
                        </option>

                    </select>

                </div>

                <div style="margin-top:30px;">

                    <button
                        type="submit"
                        name="save"
                        class="btn btn-save">
                        💾 Cập nhật
                    </button>

                    <a
                        href="index.php"
                        class="btn btn-back">
                        ↩ Quay lại
                    </a>

                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            let reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById("preview").src = e.target.result;
            }

            reader.readAsDataURL(file);

        }
    </script>

</body>

</html>