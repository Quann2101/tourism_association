<?php
session_start();
require_once '../../../config/database.php';
$map_link = $_POST['map_link'];
if (
    !isset($_SESSION['user_id']) ||
    (
        $_SESSION['role'] != 'admin' &&
        $_SESSION['role'] != 'member'
    )
) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];
if ($_SESSION['role'] == "admin") {

    $result = mysqli_query(
        $conn,
        "SELECT *
         FROM attractions
         WHERE attraction_id=$id"
    );
} else {

    $result = mysqli_query(
        $conn,
        "SELECT *
         FROM attractions
         WHERE attraction_id=$id
         AND user_id=$user_id"
    );
}

$row = mysqli_fetch_assoc($result);
if (!$row) {
    die("Không tìm thấy khu vui chơi.");
}
if (isset($_POST['submit'])) {

    $attraction_name = $_POST['attraction_name'];
    $address = $_POST['address'];
    $adult_ticket = $_POST['adult_ticket'];
    $child_ticket = $_POST['child_ticket'];
    $open_time = $_POST['open_time'];
    $close_time = $_POST['close_time'];
    $capacity = $_POST['capacity'];
    $attraction_type = $_POST['attraction_type'];
    $status = $_POST['status'];

    // Giữ ảnh cũ
    $image = $row['image'];

    // Upload ảnh mới
    if (!empty($_FILES['image']['name'])) {

        $folder = "../../../uploads/attractions/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $filename
        );

        $image = "uploads/attractions/" . $filename;
    }

    if ($_SESSION['role'] == "admin") {

        mysqli_query($conn, "
            UPDATE attractions SET
                image='$image',
                attraction_name='$attraction_name',
                address='$address',
                adult_ticket='$adult_ticket',
                child_ticket='$child_ticket',
                open_time='$open_time',
                close_time='$close_time',
                capacity='$capacity',
                attraction_type='$attraction_type',
                map_link='$map_link',
                status='$status'
            WHERE attraction_id=$id
        ");
    } else {

        mysqli_query($conn, "
            UPDATE attractions SET
                image='$image',
                attraction_name='$attraction_name',
                address='$address',
                adult_ticket='$adult_ticket',
                child_ticket='$child_ticket',
                open_time='$open_time',
                close_time='$close_time',
                capacity='$capacity',
                attraction_type='$attraction_type',
                status='$status'
            WHERE attraction_id=$id
            AND user_id=$user_id
        ");
    }

    if ($_SESSION['role'] == "admin") {
        header("Location:index.php");
    } else {
        header("Location:my_attraction.php");
    }

    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Cập nhật Khu vui chơi</title>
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
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        h2 {
            text-align: center;
            color: #17a2b8;
            margin-bottom: 10px;
            font-size: 38px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 35px;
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
        select {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            transition: .3s;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #17a2b8;
            box-shadow: 0 0 10px rgba(23, 162, 184, .2);
        }

        .btn-group {
            margin-top: 25px;
        }

        .btn-save {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #218838;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 10px;
            margin-left: 10px;
            font-weight: 600;
        }

        .btn-back:hover {
            background: #545b62;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>🎡 Cập nhật Khu vui chơi</h2>
        <p class="subtitle">
            Chỉnh sửa thông tin khu vui chơi trong hệ thống
        </p>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên khu vui chơi</label>
                <input
                    type="text"
                    name="attraction_name"
                    value="<?= $row['attraction_name'] ?>"
                    required>
            </div>
            <div class="form-group">
                <label>Ảnh khu vui chơi</label>

                <?php if (!empty($row['image'])) { ?>
                    <img src="../../../<?= $row['image'] ?>"
                        width="180"
                        style="display:block;margin-bottom:10px;border-radius:10px;">
                <?php } ?>

                <input
                    type="file"
                    name="image"
                    accept="image/*">
            </div>
            <div class="form-group">
                <label>Địa chỉ</label>
                <input
                    type="text"
                    name="address"
                    value="<?= $row['address'] ?>">
            </div>
            <div class="form-group">
                <label>Link Google Maps</label>

                <textarea
                    name="map_link"
                    rows="3"><?= $row['map_link'] ?></textarea>
            </div>
            <div class="form-group">
                <label>Giá vé người lớn (VNĐ)</label>
                <input
                    type="number"
                    name="adult_ticket"
                    value="<?= $row['adult_ticket'] ?>">
            </div>
            <div class="form-group">
                <label>Giá vé trẻ em (VNĐ)</label>
                <input
                    type="number"
                    name="child_ticket"
                    value="<?= $row['child_ticket'] ?>">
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
                <label>Công suất</label>
                <input
                    type="number"
                    name="capacity"
                    value="<?= $row['capacity'] ?>">
            </div>
            <div class="form-group">
                <label>Loại hình</label>
                <input
                    type="text"
                    name="attraction_type"
                    value="<?= $row['attraction_type'] ?>">
            </div>
            <div class="form-group">
                <label>Trạng thái</label>
                <select name="status">
                    <option value="Hoạt động"
                        <?= ($row['status'] == "Hoạt động") ? 'selected' : ''; ?>>
                        Hoạt động
                    </option>

                    <option value="Tạm ngưng"
                        <?= ($row['status'] == "Tạm ngưng") ? 'selected' : ''; ?>>
                        Tạm ngưng
                    </option>
                </select>
            </div>

            <div class="btn-group">
                <button
                    type="submit"
                    name="submit"
                    class="btn-save">
                    💾 Cập nhật
                </button>

                <?php if ($_SESSION['role'] == "admin") { ?>
                    <a href="index.php" class="btn-back">
                        ← Quay lại
                    </a>
                <?php } else { ?>

                    <a href="my_attraction.php" class="btn-back">
                        ← Quay lại
                    </a>
                <?php } ?>
            </div>
        </form>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>