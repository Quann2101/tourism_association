<?php
session_start();
require_once "../../../../config/database.php";

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != "member"
) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$id = (int)($_GET['id'] ?? 0);

$sql = "
SELECT *
FROM attractions
WHERE attraction_id='$id'
AND user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy khu vui chơi.");
}

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $attraction_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['attraction_name'])
    );

    $address = mysqli_real_escape_string(
        $conn,
        trim($_POST['address'])
    );

    $open_time = mysqli_real_escape_string(
        $conn,
        $_POST['open_time']
    );

    $close_time = mysqli_real_escape_string(
        $conn,
        $_POST['close_time']
    );

    $capacity = (int)$_POST['capacity'];

    $attraction_type = mysqli_real_escape_string(
        $conn,
        trim($_POST['attraction_type'])
    );

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );

    $map_link = mysqli_real_escape_string(
        $conn,
        trim($_POST['map_link'])
    );

    $image = $row['image'];

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {

        $folder = "../../../../uploads/attractions/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $fileName
        );

        if (
            !empty($row['image']) &&
            file_exists("../../../../" . $row['image'])
        ) {
            unlink("../../../../" . $row['image']);
        }

        $image = "uploads/attractions/" . $fileName;
    }

    mysqli_query($conn, "
    UPDATE attractions
    SET
        image='$image',
        attraction_name='$attraction_name',
        address='$address',
        open_time='$open_time',
        close_time='$close_time',
        capacity='$capacity',
        attraction_type='$attraction_type',
        status='$status',
        map_link='$map_link'
    WHERE attraction_id='$id'
    ");

    echo "
    <script>
        alert('Cập nhật khu vui chơi thành công');
        location.href='index.php';
    </script>
    ";

    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Cập nhật khu vui chơi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
            padding: 35px;
        }

        .title {
            font-size: 30px;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / span 2;
        }

        .form-group label {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: .25s;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 6px rgba(13, 110, 253, .2);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .preview {
            margin-top: 10px;
        }

        .preview img {
            width: 280px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        .btn {
            padding: 12px 26px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: .25s;
        }

        .btn-save {
            background: #0d6efd;
            color: #fff;
        }

        .btn-save:hover {
            background: #0b5ed7;
        }

        .btn-back {
            background: #6c757d;
            color: #fff;
        }

        .btn-back:hover {
            background: #565e64;
        }

        @media(max-width:900px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .preview img {
                width: 100%;
                height: 230px;
            }

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <div class="title">
                🎡 Cập nhật khu vui chơi
            </div>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="form-grid">

                    <div class="form-group">

                        <label>Tên khu vui chơi</label>

                        <input
                            type="text"
                            name="attraction_name"
                            required
                            value="<?= htmlspecialchars($row['attraction_name']) ?>">

                    </div>

                    <div class="form-group">

                        <label>Loại hình</label>

                        <input
                            type="text"
                            name="attraction_type"
                            value="<?= htmlspecialchars($row['attraction_type']) ?>">

                    </div>

                    <div class="form-group full">

                        <label>Địa chỉ</label>

                        <textarea
                            name="address"
                            required><?= htmlspecialchars($row['address']) ?></textarea>

                    </div>

                    <div class="form-group">

                        <label>Giờ mở cửa</label>

                        <input
                            type="time"
                            name="open_time"
                            value="<?= $row['open_time'] ?>">

                    </div>

                    <div class="form-group">

                        <label>Giờ đóng cửa</label>

                        <input
                            type="time"
                            name="close_time"
                            value="<?= $row['close_time'] ?>">

                    </div>
                    <div class="form-group">

                        <label>Sức chứa</label>

                        <input
                            type="number"
                            name="capacity"
                            min="0"
                            value="<?= $row['capacity'] ?>">

                    </div>

                    <div class="form-group">

                        <label>Trạng thái</label>

                        <select name="status">

                            <option
                                value="approved"
                                <?= $row['status'] == "approved" ? "selected" : "" ?>>

                                Đã duyệt

                            </option>

                            <option
                                value="pending"
                                <?= $row['status'] == "pending" ? "selected" : "" ?>>

                                Chờ duyệt

                            </option>

                            <option
                                value="rejected"
                                <?= $row['status'] == "rejected" ? "selected" : "" ?>>

                                Từ chối

                            </option>

                        </select>

                    </div>

                    <div class="form-group full">

                        <label>Google Maps (Link Embed)</label>

                        <textarea
                            name="map_link"><?= htmlspecialchars($row['map_link']) ?></textarea>

                    </div>

                    <div class="form-group">

                        <label>Ảnh khu vui chơi</label>

                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            onchange="previewImage(event)">

                    </div>

                    <div class="form-group">

                        <label>Ảnh hiện tại</label>

                        <div class="preview">

                            <?php
                            if (
                                !empty($row['image']) &&
                                file_exists("../../../../" . $row['image'])
                            ) {
                            ?>

                                <img
                                    id="preview"
                                    src="../../../../<?= $row['image'] ?>">

                            <?php
                            } else {
                            ?>

                                <img
                                    id="preview"
                                    src="../../../../uploads/no-image.png">

                            <?php } ?>

                        </div>

                    </div>

                </div>

                <div class="button-group">

                    <button
                        type="submit"
                        name="update"
                        class="btn btn-save">

                        💾 Lưu thay đổi

                    </button>

                    <a
                        href="index.php"
                        class="btn btn-back">

                        ← Quay lại

                    </a>

                </div>

            </form>

        </div>

    </div>

    <script>
        function previewImage(event) {

            const file = event.target.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function(e) {

                document.getElementById("preview").src = e.target.result;

            };

            reader.readAsDataURL(file);

        }
    </script>

</body>

</html>