<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$hotelList = mysqli_query($conn, "
SELECT hotel_id, hotel_name
FROM hotels
WHERE user_id='$user_id'
ORDER BY hotel_name
");

if (mysqli_num_rows($hotelList) == 0) {
    die("Bạn chưa có khách sạn.");
}

if (isset($_POST['save'])) {
    $hotel_id = (int)$_POST['hotel_id'];
    $room_name = mysqli_real_escape_string($conn, $_POST['room_name']);
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $room_price = (float)$_POST['room_price'];
    $capacity = (int)$_POST['capacity'];
    $room_area = (int)$_POST['room_area'];
    $quantity = (int)$_POST['quantity'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $image = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $folder = "../../../../uploads/rooms/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $filename
        );

        $image = "uploads/rooms/" . $filename;
    }

    mysqli_query($conn, "
    INSERT INTO hotel_rooms(
        hotel_id,
        room_name,
        room_type,
        room_price,
        capacity,
        room_area,
        quantity,
        description,
        image,
        status
    )
    VALUES(
        '$hotel_id',
        '$room_name',
        '$room_type',
        '$room_price',
        '$capacity',
        '$room_area',
        '$quantity',
        '$description',
        '$image',
        '$status'
    )
    ");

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
} ?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Thêm phòng</title>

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
            margin-bottom: 25px;
            color: #0d6efd;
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

            resize: vertical;

            min-height: 120px;

        }

        img {

            width: 180px;

            height: 120px;

            object-fit: cover;

            border-radius: 10px;

            margin-top: 10px;

            display: none;

        }

        .btn {

            padding: 13px 20px;

            border: none;

            border-radius: 10px;

            color: white;

            font-weight: bold;

            cursor: pointer;

            text-decoration: none;

        }

        .btn-save {

            background: #198754;

        }

        .btn-back {

            background: #6c757d;

            margin-left: 10px;

        }

        .row {

            display: flex;

            gap: 20px;

        }

        .col {

            flex: 1;

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">
            <h2>➕ Thêm phòng mới</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Khách sạn</label>
                    <select name="hotel_id" required>
                        <?php
                        mysqli_data_seek($hotelList, 0);

                        while ($hotel = mysqli_fetch_assoc($hotelList)) {
                        ?>
                            <option value="<?= $hotel['hotel_id'] ?>">
                                <?= htmlspecialchars($hotel['hotel_name']) ?>
                            </option>
                        <?php } ?>
                    </select>

                </div>
                <form
                    method="POST"
                    enctype="multipart/form-data">
                    <div class="form-group">
                        <label>
                            Tên phòng
                        </label>

                        <input
                            type="text" name="room_name"
                            required>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>
                                    Loại phòng
                                </label>

                                <select name="room_type">
                                    <option>Phòng đơn</option>
                                    <option>Phòng đôi</option>
                                    <option>Phòng VIP</option>
                                    <option>Family</option>
                                    <option>Deluxe</option>
                                </select>

                            </div>

                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>
                                    Giá phòng
                                </label>

                                <input
                                    type="number" name="room_price"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>
                                    Sức chứa
                                </label>

                                <input
                                    type="number" name="capacity"
                                    value="2">
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>
                                    Diện tích (m²)
                                </label>

                                <input
                                    type="number" name="room_area">
                            </div>

                        </div>

                        <div class="col">
                            <div class="form-group">
                                <label>
                                    Số lượng
                                </label>

                                <input
                                    type="number" name="quantity"
                                    value="1">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>
                            Ảnh phòng
                        </label>

                        <input
                            type="file" name="image" accept="image/*" onchange="previewImage(event)">

                        <img id="preview">

                    </div>

                    <div class="form-group">

                        <label>
                            Mô tả
                        </label>

                        <textarea
                            name="description"></textarea>
                    </div>

                    <div class="form-group">
                        <label>
                            Trạng thái
                        </label>

                        <select name="status">
                            <option>Hoạt động</option>
                            <option>Tạm dừng</option>
                        </select>

                    </div>
                    <div style="margin-top:30px;">

                        <button
                            type="submit"
                            name="save"
                            class="btn btn-save">
                            💾 Lưu phòng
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
            let reader = new FileReader();

            reader.onload = function() {

                let img = document.getElementById("preview");

                img.src = reader.result;

                img.style.display = "block";

            }

            reader.readAsDataURL(event.target.files[0]);

        }
    </script>
</body>

</html>