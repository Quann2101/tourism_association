<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$restaurant = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT restaurant_id
FROM restaurants
WHERE user_id='$user_id'
LIMIT 1
"));

if (!$restaurant) {
    die("Bạn chưa có nhà hàng.");
}

$restaurant_id = $restaurant['restaurant_id'];

if (isset($_POST['save'])) {

    $dish_name = mysqli_real_escape_string(
        $conn,
        $_POST['dish_name']
    );

    $food_type = mysqli_real_escape_string(
        $conn,
        $_POST['food_type']
    );

    $price = (float)$_POST['price'];

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $image = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $folder = "../../../../uploads/menu/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $filename
        );

        $image = "uploads/menu/" . $filename;
    }

    mysqli_query($conn, "
    INSERT INTO restaurant_menu(

        restaurant_id,
        dish_name,
        food_type,
        price,
        description,
        image

    )

    VALUES(

        '$restaurant_id',
        '$dish_name',
        '$food_type',
        '$price',
        '$description',
        '$image'

    )
    ");

    mysqli_query($conn, "
    UPDATE restaurants
    SET total_food=(

        SELECT COUNT(*)

        FROM restaurant_menu

        WHERE restaurant_id='$restaurant_id'

    )

    WHERE restaurant_id='$restaurant_id'
    ");

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Thêm món ăn</title>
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

        .row {

            display: flex;
            gap: 20px;

        }

        .col {

            flex: 1;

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
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;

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

                🍽️ Thêm món ăn

            </h2>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="form-group">

                    <label>

                        Tên món ăn

                    </label>

                    <input
                        type="text"
                        name="dish_name"
                        required>

                </div>

                <div class="row">

                    <div class="col">

                        <div class="form-group">

                            <label>

                                Loại món

                            </label>

                            <select name="food_type">

                                <option>Món khai vị</option>

                                <option>Món chính</option>

                                <option>Món ăn nhẹ</option>

                                <option>Món chay</option>

                                <option>Lẩu</option>

                                <option>Nướng</option>

                                <option>Hải sản</option>

                                <option>Tráng miệng</option>

                                <option>Đồ uống</option>

                            </select>

                        </div>

                    </div>

                    <div class="col">

                        <div class="form-group">

                            <label>
                                Giá (VNĐ)
                            </label>

                            <input
                                type="number"
                                name="price"
                                required>
                        </div>

                    </div>

                </div>

                <div class="form-group">

                    <label>
                        Ảnh món ăn
                    </label>

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        onchange="previewImage(event)">
                    <img id="preview">
                </div>

                <div class="form-group">
                    <label>
                        Mô tả
                    </label>

                    <textarea
                        name="description"></textarea>

                </div>
                <div style="margin-top:30px;">
                    <button
                        type="submit"
                        name="save"
                        class="btn btn-save">
                        💾 Lưu món ăn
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