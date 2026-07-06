<?php
session_start();
require_once '../../../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'member')
) {
    header("Location:index.php");
    exit();
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

if ($_SESSION['role'] == "admin") {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM attractions
        WHERE attraction_id=$id"
    );
} else {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM attractions
        WHERE attraction_id=$id
        AND user_id=$user_id"
    );
}

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Không tìm thấy khu vui chơi.");
}

if (!isset($row['map_link'])) {
    $row['map_link'] = "";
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

    $map_link = $_POST['map_link'] ?? "";

    $image = $row['image'];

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

    $sql = "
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
    ";

    $check = mysqli_query(
        $conn,
        "SHOW COLUMNS FROM attractions LIKE 'map_link'"
    );

    if (mysqli_num_rows($check) > 0) {
        $sql .= ", map_link='$map_link'";
    }

    $sql .= " WHERE attraction_id=$id";

    if ($_SESSION['role'] != "admin") {
        $sql .= " AND user_id=$user_id";
    }

    mysqli_query($conn, $sql);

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
    <title>Cập nhật khu vui chơi</title>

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
            font-size: 35px;
            margin-bottom: 10px;
            color: #17a2b8;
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
        select,
        textarea {

            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            transition: .3s;

        }

        textarea {
            resize: none;
            height: 90px;
        }

        input:focus,
        select:focus,
        textarea:focus {

            outline: none;
            border-color: #17a2b8;
            box-shadow: 0 0 8px rgba(23, 162, 184, .2);

        }

        .preview {

            width: 200px;
            border-radius: 10px;
            margin-bottom: 10px;
            display: block;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);

        }

        .btn-group {

            margin-top: 30px;
            display: flex;
            gap: 10px;

        }

        .btn-save {

            background: #28a745;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;

        }

        .btn-save:hover {
            background: #218838;
        }

        .btn-back {

            background: #6c757d;
            padding: 12px 25px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-weight: bold;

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
            Chỉnh sửa thông tin khu vui chơi
        </p>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">

                <label>Tên khu vui chơi</label>

                <input
                    type="text"
                    name="attraction_name"
                    value="<?= $row['attraction_name'] ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Ảnh hiện tại</label>

                <?php if (!empty($row['image'])) { ?>

                    <img
                        src="../../../uploads/attractions/<?= $row['image'] ?>"
                        class="preview"
                        alt="Ảnh hiện tại">

                <?php } else { ?>

                    <img
                        src="../../../assets/images/attractions/default.jpg"
                        class="preview"
                        alt="Chưa có ảnh">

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

                <label>Google Maps</label>

                <textarea
                    name="map_link"><?= $row['map_link'] ?></textarea>

            </div>

            <div class="form-group">

                <label>Giá vé người lớn</label>

                <input
                    type="number"
                    name="adult_ticket"
                    value="<?= $row['adult_ticket'] ?>">

            </div>

            <div class="form-group">

                <label>Giá vé trẻ em</label>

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

                <label>Sức chứa</label>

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
                    class="btn-save"
                    type="submit"
                    name="submit">

                    💾 Cập nhật

                </button>

                <a
                    href="<?= ($_SESSION['role'] == "admin") ? 'index.php' : 'my_attraction.php' ?>"
                    class="btn-back">

                    ← Quay lại

                </a>

            </div>

        </form>

    </div>

    <?php include '../../../uploads/translate.php'; ?>

</body>

</html>