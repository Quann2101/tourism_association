<?php

session_start();
require_once '../../config/database.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM foods
     WHERE food_id='$id'"
);

$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $province = $_POST['province'];
    $description = $_POST['description'];

    $image = $row['image'];

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {

        $fileName =
            time() . "_" .
            basename($_FILES['image']['name']);

        $target =
            "../../uploads/foods/" . $fileName;

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $target
        );

        $image =
            "/tourism_association/uploads/foods/" .
            $fileName;
    }

    mysqli_query(
        $conn,
        "UPDATE foods SET

        name='$name',
        province='$province',
        image='$image',
        description='$description'

        WHERE food_id='$id'"
    );

    header("Location:index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Sửa món ăn</title>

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
            max-width: 850px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        h2 {
            text-align: center;
            color: #ff6b00;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input,
        textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            transition: .3s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #ff6b00;
            box-shadow: 0 0 10px rgba(255, 107, 0, .15);
        }

        textarea {
            resize: vertical;
            min-height: 140px;
        }

        .current-image {
            width: 250px;
            border-radius: 12px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 3px solid #eee;
        }

        .preview {
            width: 250px;
            border-radius: 12px;
            margin-top: 15px;
            display: none;
            border: 3px solid #eee;
        }

        input[type="file"] {
            background: #fafafa;
        }

        .btn-group {
            margin-top: 25px;
            display: flex;
            gap: 12px;
        }

        .btn-save {
            background: linear-gradient(135deg,
                    #28a745,
                    #20c997);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
        }

        .btn-save:hover {
            transform: translateY(-2px);
        }

        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 14px 24px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-back:hover {
            background: #545b62;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <h2>🍜 Sửa món ăn</h2>

            <p class="subtitle">
                Cập nhật thông tin món ăn đặc sản
            </p>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="form-group">

                    <label>Tên món ăn</label>

                    <input
                        type="text"
                        name="name"
                        value="<?= $row['name'] ?>"
                        required>
                </div>

                <div class="form-group">

                    <label>Tỉnh / Thành phố</label>

                    <input
                        type="text"
                        name="province"
                        value="<?= $row['province'] ?>"
                        required>
                </div>

                <div class="form-group">

                    <label>Ảnh hiện tại</label>

                    <img
                        src="<?= $row['image'] ?>"
                        class="current-image">
                </div>

                <div class="form-group">
                    <label>Chọn ảnh mới</label>
                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        onchange="previewImage(event)">
                    <img
                        id="preview"
                        class="preview">
                </div>

                <div class="form-group">

                    <label>Mô tả</label>
                    <textarea
                        name="description"><?= $row['description'] ?></textarea>
                </div>
                <div class="btn-group">

                    <button
                        type="submit"
                        name="submit"
                        class="btn-save">
                        💾 Cập nhật
                    </button>

                    <a
                        href="index.php"
                        class="btn-back">
                        ← Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {

            const preview =
                document.getElementById('preview');

            preview.src =
                URL.createObjectURL(
                    event.target.files[0]
                );

            preview.style.display = "block";
        }
    </script>
</body>

</html>