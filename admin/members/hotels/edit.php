<?php
session_start();

require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../login.php");
    exit();
}

$id = (int)$_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM hotels WHERE hotel_id = $id"
);

$row = mysqli_fetch_assoc($result);
if (!$row) {
    die("Không tìm thấy khách sạn.");
}

/*PHÂN QUYỀN*/

$current_user = $_SESSION['user_id'];
$current_role = $_SESSION['role'];

if (
    $current_role != "admin" &&
    $row['user_id'] != $current_user
) {
    die("Bạn không có quyền chỉnh sửa khách sạn này.");
}

if (isset($_POST['submit'])) {
    $map_link = $_POST['map_link'];
    $hotel_name    = $_POST['hotel_name'];
    $address       = $_POST['address'];
    $phone         = $_POST['phone'];
    $email         = $_POST['email'];
    $star_rating   = $_POST['star_rating'];
    $total_rooms   = $_POST['total_rooms'];
    $min_price     = $_POST['min_price'];
    $max_price     = $_POST['max_price'];
    $status        = $_POST['status'];
    $hotel_type    = $_POST['hotel_type'];

    // Giữ ảnh cũ
    $image = $row['image'];

    // Nếu có chọn ảnh mới
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $folder = "../../../uploads/hotels/";

        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        $allow = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allow)) {

            // Xóa ảnh cũ nếu có
            if (
                !empty($row['image']) &&
                file_exists("../../../" . $row['image'])
            ) {
                unlink("../../../" . $row['image']);
            }

            $filename = "hotel_" . time() . rand(1000, 9999) . "." . $ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $folder . $filename
            );

            $image = "uploads/hotels/" . $filename;
        }
    }

    mysqli_query(
        $conn,
        "UPDATE hotels SET
            image='$image',
            hotel_name='$hotel_name',
            address='$address',
            phone='$phone',
            email='$email',
            star_rating='$star_rating',
            total_rooms='$total_rooms',
            min_price='$min_price',
            max_price='$max_price',
            map_link='$map_link',
            hotel_type='$hotel_type',
            status='$status'
        WHERE hotel_id=$id"
    );

    if ($_SESSION['role'] == "admin") {
        header("Location: index.php");
    } else {
        header("Location: ../my_business.php");
    }

    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Cập nhật Khách sạn</title>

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
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        h2 {
            text-align: center;
            color: #007bff;
            margin-bottom: 35px;
            font-size: 38px;
        }

        .form-group {
            margin-bottom: 22px;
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
            border-radius: 12px;
            font-size: 15px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 10px rgba(0, 123, 255, .15);
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save {
            background: #28a745;
            color: white;
            border: none;
            padding: 14px 24px;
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
            padding: 14px 24px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-back:hover {
            background: #545b62;
        }
    </style>

</head>

<body>

    <div class="container">
        <h2>🏨 Cập nhật Khách sạn</h2>
        <form method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label>Tên khách sạn</label>
                <input
                    type="text"
                    name="hotel_name"
                    value="<?= $row['hotel_name'] ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <input
                    type="text"
                    name="address"
                    value="<?= $row['address'] ?>">
            </div>

            <div class="form-group">
                <label>Google Map (Embed)</label>
                <textarea
                    name="map_link"
                    rows="4"><?= htmlspecialchars($row['map_link']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input
                    type="text"
                    name="phone"
                    value="<?= $row['phone'] ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?= $row['email'] ?>">
            </div>

            <div class="form-group">
                <label>Ảnh khách sạn</label>

                <?php if (!empty($row['image'])) { ?>
                    <img src="../../../<?= $row['image'] ?>"
                        width="200"
                        style="display:block;margin-bottom:10px;border-radius:10px;">
                <?php } ?>

                <input
                    type="file"
                    name="image"
                    accept="image/*">
            </div>

            <div class="form-group">
                <label>Số sao</label>
                <input
                    type="number"
                    name="star_rating"
                    min="1"
                    max="5"
                    value="<?= $row['star_rating'] ?>">
            </div>
            <div class="form-group">
                <label>Loại hình</label>
                <select name="hotel_type">

                    <option value="Khách sạn"
                        <?= ($row['hotel_type'] == "Khách sạn") ? "selected" : "" ?>>
                        Khách sạn
                    </option>

                    <option value="Homestay"
                        <?= ($row['hotel_type'] == "Homestay") ? "selected" : "" ?>>
                        Homestay
                    </option>

                    <option value="Village"
                        <?= ($row['hotel_type'] == "Village") ? "selected" : "" ?>>
                        Village
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Tổng số phòng</label>
                <input
                    type="number"
                    name="total_rooms"
                    value="<?= $row['total_rooms'] ?>">
            </div>

            <div class="form-group">
                <label>Giá thấp nhất (VNĐ)</label>
                <input
                    type="number"
                    name="min_price"
                    value="<?= $row['min_price'] ?>">
            </div>

            <div class="form-group">
                <label>Giá cao nhất (VNĐ)</label>
                <input
                    type="number"
                    name="max_price"
                    value="<?= $row['max_price'] ?>">
            </div>

            <div class="form-group">
                <label>Trạng thái</label>
                <select name="status">
                    <option
                        value="Hoạt động"
                        <?= ($row['status'] == "Hoạt động") ? "selected" : "" ?>>
                        Hoạt động
                    </option>

                    <option
                        value="Tạm ngưng"
                        <?= ($row['status'] == "Tạm ngưng") ? "selected" : "" ?>>
                        Tạm ngưng
                    </option>
                </select>
            </div>

            <div class="button-group">
                <button
                    type="submit"
                    name="submit"
                    class="btn-save">
                    💾 Cập nhật
                </button>
                <?php
                $back = ($_SESSION['role'] == "admin")
                    ? "index.php"
                    : "../my_business.php";
                ?>

                <a href="<?= $back ?>" class="btn-back">
                    ← Quay lại
                </a>
            </div>
        </form>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>