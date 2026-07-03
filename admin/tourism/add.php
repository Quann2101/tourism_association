<?php

session_start();
require_once '../../config/database.php';

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $province = $_POST['province'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $map_link = $_POST['map_link'];

    $image = "";

    if (!empty($_FILES['image']['name'])) {
        $folder = "../../uploads/tourism/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $fileName = time() . "_" . $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $fileName
        );

        $image = "/tourism_association/uploads/tourism/" . $fileName;
    }

    mysqli_query(
        $conn,

        "INSERT INTO tourism(
        name,
        province,
        category,
        image,
        description,
        map_link
        )

        VALUES(

        '$name',
        '$province',
        '$category',
        '$image',
        '$description',
        '$map_link'

        )"
    );

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thêm Điểm Đến</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7fb;
            padding: 40px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .card {

            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);

        }

        h2 {
            text-align: center;
            color: #009688;
            margin-bottom: 25px;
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
        select,
        textarea {

            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;

        }

        input:focus,
        select:focus,
        textarea:focus {

            outline: none;
            border-color: #009688;

        }

        textarea {
            resize: vertical;
        }

        .preview {
            margin-top: 10px;
            max-width: 250px;
            border-radius: 10px;
            display: none;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-save {

            background: #16a34a;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;

        }

        .btn-save:hover {
            background: #15803d;
        }

        .btn-back {

            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;

        }

        .btn-back:hover {
            background: #475569;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="card">

            <h2>🌍 Thêm Điểm Đến Du Lịch</h2>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="form-group">

                    <label>Tên địa điểm</label>

                    <input
                        type="text"
                        name="name"
                        required>
                </div>

                <div class="form-group">

                    <label>Tỉnh / Thành phố</label>

                    <input
                        type="text"
                        name="province"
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

                        <option value="Tâm linh">
                            Tâm linh
                        </option>

                        <option value="Sinh thái">
                            Sinh thái
                        </option>

                        <option value="Biển đảo">
                            Biển đảo
                        </option>

                        <option value="Ẩm thực">
                            Ẩm thực
                        </option>

                        <option value="Làng nghề">
                            Làng nghề
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Ảnh địa điểm</label>

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        onchange="previewImage(event)"
                        required>

                    <img
                        id="preview"
                        class="preview">

                </div>

                <div class="form-group">

                    <label>Mô tả</label>

                    <textarea
                        name="description"
                        rows="6"></textarea>

                </div>

                <div class="form-group">

                    <label>Google Maps Link</label>

                    <input
                        type="text"
                        name="map_link">

                </div>

                <div class="btn-group">

                    <button
                        type="submit"
                        name="submit"
                        class="btn-save">
                        💾 Lưu địa điểm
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
                document.getElementById("preview");

            preview.src =
                URL.createObjectURL(
                    event.target.files[0]
                );
            preview.style.display = "block";
        }
    </script>
</body>
</html>