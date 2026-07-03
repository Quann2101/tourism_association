<?php

session_start();
require_once '../../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../login/login.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM news
     WHERE news_id='$id'"
);

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $image = $row['image'];

    if (!empty($_FILES['image']['name'])) {
        $imageName =
            time() . "_" .
            basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../../uploads/news/" . $imageName
        );

        $image =
            "/tourism_association/uploads/news/" .
            $imageName;
    }

    mysqli_query(
        $conn,

        "UPDATE news SET

        title='$title',
        content='$content',
        image='$image'

        WHERE news_id='$id'"
    );

    header("Location:index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Sửa Tin tức</title>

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
        }

        .form-box {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        h2 {
            color: #0d6efd;
            margin-bottom: 10px;
            text-align: center;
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

        input[type=text],
        textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
        }

        input[type=file] {
            width: 100%;
            padding: 12px;
            border: 1px dashed #bbb;
            border-radius: 10px;
            background: #fafafa;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 10px rgba(13, 110, 253, .15);
        }

        textarea {
            min-height: 250px;
            resize: vertical;
        }

        .current-image {
            margin-top: 10px;
        }

        .current-image img {
            width: 300px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
        }

        .preview {
            margin-top: 15px;
        }

        .preview img {
            max-width: 300px;
            border-radius: 12px;
            display: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
        }

        .btn-save {
            background: #198754;
            color: white;
            border: none;
            padding: 12px 24px;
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
            padding: 12px 24px;
            border-radius: 10px;
            margin-left: 10px;
        }

        .btn-back:hover {
            background: #565e64;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-box">
            <h2>✏️ Sửa Tin tức</h2>

            <p class="subtitle">
                Cập nhật nội dung bài viết
            </p>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="form-group">

                    <label>Tiêu đề</label>

                    <input
                        type="text"
                        name="title"
                        value="<?= htmlspecialchars($row['title']) ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Nội dung</label>

                    <textarea
                        name="content"
                        required><?= htmlspecialchars($row['content']) ?></textarea>

                </div>

                <div class="form-group">

                    <label>Ảnh hiện tại</label>

                    <div class="current-image">

                        <?php if (!empty($row['image'])) { ?>

                            <img src="<?= $row['image'] ?>">

                        <?php } else { ?>

                            <p>Chưa có ảnh</p>

                        <?php } ?>

                    </div>

                </div>

                <div class="form-group">

                    <label>Chọn ảnh mới</label>

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        onchange="previewImage(event)">
                    <div class="preview">
                        <img id="preview">
                    </div>
                </div>

                <button
                    type="submit"
                    name="update"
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
    </div>

    <script>
        function previewImage(event) {
            const preview =
                document.getElementById('preview');

            preview.src =
                URL.createObjectURL(
                    event.target.files[0]
                );

            preview.style.display = 'block';
        }
    </script>
</body>
</html>