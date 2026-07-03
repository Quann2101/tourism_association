<?php
session_start();
require_once '../../../config/database.php';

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

if ($_SESSION['role'] == 'admin') {

    $result = mysqli_query(
        $conn,
        "SELECT *
        FROM travel_agencies
        WHERE agency_id=$id"
    );
} else {

    $result = mysqli_query(
        $conn,
        "SELECT *
        FROM travel_agencies
        WHERE agency_id=$id
        AND user_id=$user_id"
    );
}

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Bạn không có quyền chỉnh sửa doanh nghiệp này!");
}

if (isset($_POST['submit'])) {
    $agency_name = $_POST['agency_name'];
    $address = $_POST['address'];
    $map_link = $_POST['map_link'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $website = $_POST['website'];
    $representative = $_POST['representative'];
    $license_number = $_POST['license_number'];
    $business_type = $_POST['business_type'];
    $tours = $_POST['tours'];
    $status = $_POST['status'];

    // Giữ ảnh cũ
    $image = $row['image'];

    // Upload ảnh mới
    if (!empty($_FILES['image']['name'])) {

        $folder = "../../../uploads/travel/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $filename
        );

        $image = "uploads/travel/" . $filename;
    }

    if ($_SESSION['role'] == 'admin') {
        mysqli_query($conn, "
            UPDATE travel_agencies SET
            image='$image',
            agency_name='$agency_name',
            address='$address',
            map_link='$map_link',
            phone='$phone',
            email='$email',
            website='$website',
            representative='$representative',
            license_number='$license_number',
            business_type='$business_type',
            tours='$tours',
            status='$status'
            WHERE agency_id=$id
        ");

        header("Location:index.php");
    } else {
        mysqli_query($conn, "
            UPDATE travel_agencies SET
            image='$image',
            agency_name='$agency_name',
            address='$address',
            map_link='$map_link',
            phone='$phone',
            email='$email',
            website='$website',
            representative='$representative',
            license_number='$license_number',
            business_type='$business_type',
            tours='$tours',
            status='$status'
            WHERE agency_id=$id
            AND user_id=$user_id

        ");

        header("Location:my_travel.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Cập nhật Công ty Lữ hành</title>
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
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        h2 {
            text-align: center;
            color: #6f42c1;
            margin-bottom: 30px;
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
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #6f42c1;
            box-shadow: 0 0 8px rgba(111, 66, 193, .2);
        }

        textarea {
            min-height: 120px;
        }

        .btn-save {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            margin-left: 10px;
        }

        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        .skiptranslate {
            display: none !important;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>🚌 Cập nhật Công ty Lữ hành</h2>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên công ty</label>
                <input
                    type="text"
                    name="agency_name"
                    value="<?= htmlspecialchars($row['agency_name']) ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Ảnh công ty</label>

                <?php if (!empty($row['image'])) { ?>
                    <img
                        src="../../../<?= $row['image'] ?>"
                        width="180"
                        style="display:block;margin-bottom:10px;border-radius:10px;">
                <?php } ?>

                <input type="file" name="image" accept="image/*">
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <input
                    type="text"
                    name="address"
                    value="<?= htmlspecialchars($row['address']) ?>">
            </div>

            <div class="form-group">
                <label>Google Maps (Embed)</label>
                <textarea
                    name="map_link"
                    rows="4"><?= htmlspecialchars($row['map_link']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input
                    type="text"
                    name="phone"
                    value="<?= htmlspecialchars($row['phone']) ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?= htmlspecialchars($row['email']) ?>">
            </div>

            <div class="form-group">
                <label>Website</label>
                <input
                    type="text"
                    name="website"
                    value="<?= htmlspecialchars($row['website']) ?>">
            </div>

            <div class="form-group">
                <label>Người đại diện</label>
                <input
                    type="text"
                    name="representative"
                    value="<?= htmlspecialchars($row['representative']) ?>">
            </div>

            <div class="form-group">
                <label>Số giấy phép</label>
                <input
                    type="text"
                    name="license_number"
                    value="<?= htmlspecialchars($row['license_number']) ?>">
            </div>

            <div class="form-group">
                <label>Loại hình</label>
                <select name="business_type">
                    <option value="Nội địa"
                        <?= ($row['business_type'] == "Nội địa") ? "selected" : "" ?>>
                        Nội địa
                    </option>

                    <option value="Quốc tế"
                        <?= ($row['business_type'] == "Quốc tế") ? "selected" : "" ?>>
                        Quốc tế
                    </option>

                    <option value="Nội địa & Quốc tế"
                        <?= ($row['business_type'] == "Nội địa & Quốc tế") ? "selected" : "" ?>>
                        Nội địa & Quốc tế
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Danh sách tour</label>
                <textarea name="tours"><?= htmlspecialchars($row['tours']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Trạng thái</label>

                <select name="status">

                    <option value="Hoạt động"
                        <?= ($row['status'] == "Hoạt động") ? "selected" : "" ?>>
                        Hoạt động
                    </option>

                    <option value="Tạm ngưng"
                        <?= ($row['status'] == "Tạm ngưng") ? "selected" : "" ?>>
                        Tạm ngưng
                    </option>

                </select>
            </div>

            <button
                type="submit"
                name="submit"
                class="btn-save">
                💾 Lưu thay đổi
            </button>

            <?php if ($_SESSION['role'] == 'admin') { ?>
                <a href="index.php" class="btn-back">
                    ← Quay lại
                </a>
            <?php } else { ?>
                <a href="my_travel.php" class="btn-back">
                    ← Quay lại
                </a>
            <?php } ?>
        </form>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>