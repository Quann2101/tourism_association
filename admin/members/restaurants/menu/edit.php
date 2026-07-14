<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$id = (int)$_GET['id'];

$sql = "
SELECT rm.*
FROM restaurant_menu rm
JOIN restaurants r
ON rm.restaurant_id = r.restaurant_id
WHERE rm.menu_id='$id'
AND r.user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {

    die("Không tìm thấy món ăn.");
}

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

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

    $image = $row['image'];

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
    UPDATE restaurant_menu
    SET

        dish_name='$dish_name',
        food_type='$food_type',
        price='$price',
        description='$description',
        image='$image'

    WHERE menu_id='$id'
    ");

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>

        Sửa món ăn

    </title>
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
        }

        .btn {
            padding: 13px 20px;
            border: none;
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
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

                ✏️ Chỉnh sửa món ăn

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
                        value="<?= htmlspecialchars($row['dish_name']) ?>"
                        required>

                </div>

                <div class="row">

                    <div class="col">

                        <div class="form-group">

                            <label>

                                Loại món

                            </label>

                            <select name="food_type">

                                <option <?= $row['food_type'] == "Món khai vị" ? "selected" : "" ?>>
                                    Món khai vị
                                </option>

                                <option <?= $row['food_type'] == "Món chính" ? "selected" : "" ?>>
                                    Món chính
                                </option>

                                <option <?= $row['food_type'] == "Món ăn nhẹ" ? "selected" : "" ?>>
                                    Món ăn nhẹ
                                </option>

                                <option <?= $row['food_type'] == "Món chay" ? "selected" : "" ?>>
                                    Món chay
                                </option>

                                <option <?= $row['food_type'] == "Lẩu" ? "selected" : "" ?>>
                                    Lẩu
                                </option>

                                <option <?= $row['food_type'] == "Nướng" ? "selected" : "" ?>>
                                    Nướng
                                </option>

                                <option <?= $row['food_type'] == "Hải sản" ? "selected" : "" ?>>
                                    Hải sản
                                </option>

                                <option <?= $row['food_type'] == "Tráng miệng" ? "selected" : "" ?>>
                                    Tráng miệng
                                </option>

                                <option <?= $row['food_type'] == "Đồ uống" ? "selected" : "" ?>>
                                    Đồ uống
                                </option>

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
                                value="<?= $row['price'] ?>"
                                required>

                        </div>

                    </div>

                </div>

                <div class="form-group">

                    <label>

                        Ảnh hiện tại

                    </label>

                    <?php
                    $image = !empty($row['image'])
                        ? "../../../../" . $row['image']
                        : "../../../../assets/images/restaurants/default-food.jpg";
                    ?>

                    <img
                        id="preview"
                        src="<?= $image ?>">

                </div>

                <div class="form-group">

                    <label>

                        Đổi ảnh

                    </label>

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        onchange="previewImage(event)">

                </div>

                <div class="form-group">

                    <label>

                        Mô tả

                    </label>

                    <textarea
                        name="description"><?= htmlspecialchars($row['description']) ?></textarea>

                </div>
                <div style="margin-top:30px;">

                    <button
                        type="submit"
                        name="update"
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

            let reader = new FileReader();

            reader.onload = function() {

                document.getElementById("preview").src = reader.result;

            }

            reader.readAsDataURL(event.target.files[0]);

        }
    </script>
</body>
</html>