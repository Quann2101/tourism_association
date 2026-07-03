<?php
session_start();
require_once '../../config/database.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM tourism
    WHERE tourism_id='$id'"
);

$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $province = $_POST['province'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $map_link = $_POST['map_link'];

    $image = $row['image'];

    if (!empty($_FILES['image']['name'])) {
        $folder = "../../uploads/tourism/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $fileName =
            time() . "_" .
            $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $fileName
        );

        $image =
            "/tourism_association/uploads/tourism/"
            . $fileName;
    }

    mysqli_query(
        $conn,

        "UPDATE tourism SET

        name='$name',
        province='$province',
        category='$category',
        image='$image',
        description='$description',
        map_link='$map_link'

        WHERE tourism_id='$id'
        "
    );

    header("Location:index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Sửa điểm đến</title>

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

        .current-image {
            width: 250px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: block;
        }

        .preview {
            margin-top: 15px;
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
            background: #f59e0b;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #d97706;
        }

        .btn-back {
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
        }

        .btn-back:hover {
            background: #475569;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <h2>✏️ Sửa Điểm Đến Du Lịch</h2>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="form-group">

                    <label>Tên địa điểm</label>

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

                    <label>Danh mục</label>

                    <select
                        name="category"
                        required>

                        <option value="Tâm linh"
                            <?= $row['category'] == "Tâm linh" ? "selected" : "" ?>>
                            Tâm linh
                        </option>

                        <option value="Sinh thái"
                            <?= $row['category'] == "Sinh thái" ? "selected" : "" ?>>
                            Sinh thái
                        </option>

                        <option value="Biển đảo"
                            <?= $row['category'] == "Biển đảo" ? "selected" : "" ?>>
                            Biển đảo
                        </option>

                        <option value="Ẩm thực"
                            <?= $row['category'] == "Ẩm thực" ? "selected" : "" ?>>
                            Ẩm thực
                        </option>

                        <option value="Làng nghề"
                            <?= $row['category'] == "Làng nghề" ? "selected" : "" ?>>
                            Làng nghề
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Ảnh hiện tại</label>

                    <?php if (!empty($row['image'])) { ?>

                        <img
                            src="<?= $row['image'] ?>"
                            class="current-image">

                    <?php } ?>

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
                        name="description"
                        rows="6"><?= $row['description'] ?></textarea>
                </div>

                <div class="form-group">

                    <label>Google Maps Link</label>

                    <input
                        type="text"
                        name="map_link"
                        value="<?= $row['map_link'] ?>">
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
            let preview =
                document.getElementById("preview");

            preview.src =
                URL.createObjectURL(
                    event.target.files[0]
                );

            preview.style.display =
                "block";
        }
    </script>
</body>
</html>