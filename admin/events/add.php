<?php

session_start();
include '../../config/database.php';

if (isset($_POST['save'])) {

    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $image = "";

    if (!empty($_FILES['image']['name'])) {

        $fileName = time() . "_" . $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../../uploads/events/" . $fileName
        );

        $image = "/tourism_association/uploads/events/" . $fileName;
    }

    $sql = "INSERT INTO events
    (
        event_name,
        event_date,
        location,
        description,
        image
    )
    VALUES
    (
        '$event_name',
        '$event_date',
        '$location',
        '$description',
        '$image'
    )";

    mysqli_query($conn, $sql);

    header("Location:index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thêm Sự kiện</title>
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
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 10px;
            font-size: 34px;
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
            color: #333;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            transition: .3s;
        }

        textarea {
            min-height: 180px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 8px rgba(13, 110, 253, .2);
        }

        input[type=file] {
            padding: 10px;
        }

        .action-group {
            margin-top: 25px;
        }

        .btn-save {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-save:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 10px;
            margin-left: 10px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-back:hover {
            background: #545b62;
        }

        .preview-box {
            margin-top: 10px;
        }

        .preview-box img {
            width: 250px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>🎉 Thêm Sự kiện</h2>

        <p class="subtitle">
            Thêm sự kiện du lịch mới vào hệ thống
        </p>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên sự kiện</label>

                <input
                    type="text"
                    name="event_name"
                    required>
            </div>

            <div class="form-group">

                <label>Ngày tổ chức</label>

                <input
                    type="date"
                    name="event_date"
                    required>
            </div>

            <div class="form-group">

                <label>Địa điểm</label>

                <input
                    type="text"
                    name="location"
                    required>
            </div>

            <div class="form-group">

                <label>Mô tả sự kiện</label>

                <textarea
                    name="description"></textarea>
            </div>

            <div class="form-group">

                <label>Ảnh sự kiện</label>

                <input
                    type="file"
                    name="image"
                    accept="image/*">
            </div>

            <div class="action-group">

                <button
                    type="submit"
                    name="save"
                    class="btn-save">
                    💾 Lưu sự kiện
                </button>

                <a
                    href="index.php"
                    class="btn-back">
                    ← Quay lại
                </a>
            </div>
        </form>
    </div>
    <?php include '../../uploads/translate.php'; ?>
</body>

</html>