<?php

session_start();
require_once '../../config/database.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM events
    WHERE event_id='$id'"
);

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $image = $row['image'];

    if (!empty($_FILES['image']['name'])) {

        $fileName = time() . "_" . $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../../uploads/events/" . $fileName
        );

        $image = "/tourism_association/uploads/events/" . $fileName;
    }

    mysqli_query(
        $conn,
        "UPDATE events SET

        event_name='$event_name',
        event_date='$event_date',
        location='$location',
        description='$description',
        image='$image'

        WHERE event_id='$id'"
    );

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Cập nhật Sự kiện</title>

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
            background: #fff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        h2 {
            text-align: center;
            color: #007bff;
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
            padding: 12px 14px;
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
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, .2);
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

        .action-group {
            margin-top: 25px;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>🎉 Cập nhật Sự kiện</h2>

        <p class="subtitle">
            Chỉnh sửa thông tin sự kiện du lịch
        </p>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Tên sự kiện</label>

                <input
                    type="text"
                    name="event_name"
                    value="<?= $row['event_name'] ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Ngày tổ chức</label>

                <input
                    type="date"
                    name="event_date"
                    value="<?= $row['event_date'] ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Địa điểm</label>

                <input
                    type="text"
                    name="location"
                    value="<?= $row['location'] ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Ảnh sự kiện hiện tại</label>

                <br>

                <img
                    src="<?= $row['image'] ?>"
                    width="250"
                    style="
        border-radius:10px;
        margin-bottom:10px;
        ">
            </div>

            <div class="form-group">
                <label>Chọn ảnh mới</label>

                <input
                    type="file"
                    name="image"
                    accept="image/*">
            </div>

            <div class="form-group">
                <label>Mô tả sự kiện</label>

                <textarea
                    name="description"><?= $row['description'] ?></textarea>
            </div>

            <div class="action-group">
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
            </div>
        </form>
    </div>
    <?php include '../../uploads/translate.php'; ?>
</body>

</html>