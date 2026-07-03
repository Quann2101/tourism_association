<?php

session_start();
require_once '../../config/database.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM gallery
     WHERE gallery_id='$id'"
);

$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];

    $image = $row['image'];

    if (!empty($_FILES['image']['name'])) {
        $imageName =
            time() . "_" .
            $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../../uploads/gallery/" . $imageName
        );

        $image =
            "/tourism_association/uploads/gallery/" .
            $imageName;
    }

    mysqli_query(
        $conn,

        "UPDATE gallery SET

        title='$title',
        image='$image',
        category='$category'

        WHERE gallery_id='$id'"
    );

    header("Location:index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <title>Sửa ảnh thư viện</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            padding: 40px;
        }

        .box {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 10px rgba(13, 110, 253, .2);
        }

        .preview {
            margin-bottom: 20px;
        }

        .preview img {
            width: 280px;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
        }

        .btn-save {
            background: #198754;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #157347;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 10px;
            margin-left: 10px;
        }

        .btn-back:hover {
            background: #565e64;
        }
    </style>

</head>

<body>

    <div class="box">

        <h2>🖼 Sửa ảnh thư viện</h2>

        <form
            method="POST"
            enctype="multipart/form-data">

            <div class="form-group">

                <label>Tiêu đề ảnh</label>

                <input
                    type="text"
                    name="title"
                    value="<?= $row['title'] ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Danh mục</label>

                <select
                    name="category"
                    required>

                    <option
                        value="Du lịch"
                        <?= ($row['category'] == 'Du lịch') ? 'selected' : '' ?>>
                        🌍 Du lịch
                    </option>

                    <option
                        value="Lễ hội"
                        <?= ($row['category'] == 'Lễ hội') ? 'selected' : '' ?>>
                        🎉 Lễ hội
                    </option>

                    <option
                        value="Ẩm thực"
                        <?= ($row['category'] == 'Ẩm thực') ? 'selected' : '' ?>>
                        🍜 Ẩm thực
                    </option>

                    <option
                        value="Văn hóa"
                        <?= ($row['category'] == 'Văn hóa') ? 'selected' : '' ?>>
                        🏛 Văn hóa
                    </option>

                </select>

            </div>

            <div class="preview">

                <label>Ảnh hiện tại</label>

                <br>

                <img src="<?= $row['image'] ?>">

            </div>

            <div class="form-group">

                <label>Chọn ảnh mới (nếu muốn thay)</label>

                <input
                    type="file"
                    name="image"
                    accept="image/*">

            </div>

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

        </form>

    </div>

</body>

</html>