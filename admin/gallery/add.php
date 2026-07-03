<?php

session_start();
require_once '../../config/database.php';

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];

    $image = "";

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];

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

        "INSERT INTO gallery(
            title,
            image,
            category
        )

        VALUES(
            '$title',
            '$image',
            '$category'
        )"
    );

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <title>Thêm ảnh thư viện</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            padding: 40px;
        }

        .box {
            max-width: 800px;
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

        <h2>🖼 Thêm ảnh thư viện</h2>

        <form
            method="POST"
            enctype="multipart/form-data">

            <div class="form-group">

                <label>Tiêu đề ảnh</label>

                <input
                    type="text"
                    name="title"
                    required>
            </div>

            <div class="form-group">

                <label>Danh mục</label>

                <select
                    name="category"
                    required>

                    <option value="">
                        -- Chọn danh mục --
                    </option>

                    <option value="Du lịch">
                        🌍 Du lịch
                    </option>

                    <option value="Lễ hội">
                        🎉 Lễ hội
                    </option>

                    <option value="Ẩm thực">
                        🍜 Ẩm thực
                    </option>

                    <option value="Văn hóa">
                        🏛 Văn hóa
                    </option>
                </select>
            </div>

            <div class="form-group">

                <label>Chọn ảnh</label>

                <input
                    type="file"
                    name="image"
                    accept="image/*"
                    required>
            </div>

            <button
                type="submit"
                name="submit"
                class="btn-save">
                💾 Lưu ảnh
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