<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Không tìm thấy khách sạn.");
}

$hotel_id = (int)$_GET['id'];

/* Kiểm tra khách sạn có thuộc hội viên hay không */
$sql = "
SELECT *
FROM hotels
WHERE hotel_id='$hotel_id'
AND user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Bạn không có quyền chỉnh sửa khách sạn này.");
}

$hotel = mysqli_fetch_assoc($result);

$message = "";

/* Cập nhật */
if (isset($_POST['update'])) {

    $hotel_name = mysqli_real_escape_string($conn, trim($_POST['hotel_name']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $website = mysqli_real_escape_string($conn, trim($_POST['website']));
    $map_link = mysqli_real_escape_string($conn, trim($_POST['map_link']));
    $hotel_type = mysqli_real_escape_string($conn, trim($_POST['hotel_type']));

    $star_rating = (int)$_POST['star_rating'];
    $total_rooms = (int)$_POST['total_rooms'];

    $image = $hotel['image'];

    /*================ Upload ảnh =================*/
    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {

        $ext = strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );

        $filename =
            "uploads/hotels/hotel_" .
            time() .
            rand(1000, 9999) .
            "." .
            $ext;

        if (
            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                "../../../../" . $filename
            )
        ) {

            if (
                !empty($hotel['image']) &&
                file_exists("../../../../" . $hotel['image'])
            ) {
                unlink("../../../../" . $hotel['image']);
            }

            $image = $filename;
        }
    }

    /*================ Update khách sạn =================*/
    $update = "
    UPDATE hotels SET
        image='$image',
        map_link='$map_link',
        hotel_name='$hotel_name',
        address='$address',
        email='$email',
        website='$website',
        star_rating='$star_rating',
        hotel_type='$hotel_type',
        total_rooms='$total_rooms'
    WHERE hotel_id='$hotel_id'
    AND user_id='$user_id'
    ";

    if (mysqli_query($conn, $update)) {

        /*================ Xóa danh sách liên hệ cũ =================*/
        mysqli_query(
            $conn,
            "
            DELETE FROM contacts
            WHERE object_type='hotel'
            AND object_id='$hotel_id'
            "
        );

        /*================ Lưu danh sách liên hệ mới =================*/
        if (isset($_POST['contact_phone'])) {

            foreach ($_POST['contact_phone'] as $i => $phone) {

                $phone = trim($phone);

                if ($phone == "") {
                    continue;
                }

                $contact_name = mysqli_real_escape_string(
                    $conn,
                    $_POST['contact_title'][$i]
                );

                $phone = mysqli_real_escape_string(
                    $conn,
                    $phone
                );

                $is_public = (int)($_POST['contact_public'][$i] ?? 0);

                mysqli_query(
                    $conn,
                    "
            INSERT INTO contacts(
                object_type,
                object_id,
                contact_name,
                phone,
                is_public,
                sort_order
            )
            VALUES(
                'hotel',
                '$hotel_id',
                '$contact_name',
                '$phone',
                '$is_public',
                '$i'
            )
            "
                );
            }
        }

        $hotel = mysqli_fetch_assoc(
            mysqli_query(
                $conn,
                "
                SELECT *
                FROM hotels
                WHERE hotel_id='$hotel_id'
                AND user_id='$user_id'
                LIMIT 1
                "
            )

        );

        $message = "Cập nhật thành công.";
    } else {

        $message = "Có lỗi xảy ra: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Cập nhật khách sạn</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI';
        }

        body {
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        h2 {
            margin-bottom: 25px;
            color: #1d4ed8;
        }

        .message {
            padding: 15px;
            background: #d4edda;
            color: #155724;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 18px;
        }

        .col {
            flex: 1;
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
            outline: none;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        .preview {
            width: 220px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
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
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 10px;
            margin-left: 10px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
            padding: 12px 15px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .contact-item select {
            width: 220px;
            margin: 0;
        }

        .contact-item input[type=text] {
            width: 350px;
            margin: 0;
        }

        .contact-item label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            font-weight: 600;
            white-space: nowrap;
        }

        .contact-item input[type=checkbox] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .btn-delete-phone {
            width: 42px;
            height: 42px;
            border: none;
            background: #ef4444;
            color: #fff;
            font-size: 18px;
            border-radius: 8px;
            cursor: pointer;
            transition: .25s;
        }

        .btn-delete-phone:hover {
            background: #dc2626;
        }

        .btn-add-phone {
            margin-top: 10px;
            padding: 12px 20px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: .25s;
        }

        .btn-add-phone:hover {
            background: #1d4ed8;
        }

        .image-box {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            width: 300px;
        }

        .image-box label {
            margin-bottom: 10px;
            font-weight: 600;
        }

        .image-box input[type=file] {
            margin-top: 15px;
        }

        .preview {
            width: 280px;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #ddd;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>🏨 Cập nhật thông tin khách sạn</h2>
        <?php if ($message != "") { ?>
            <div class="message">
                <?= $message ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col">
                    <label>Tên khách sạn</label>
                    <input
                        type="text"
                        name="hotel_name"
                        required
                        value="<?= htmlspecialchars($hotel['hotel_name']) ?>">
                </div>

                <div class="col">

                    <label>Loại khách sạn</label>

                    <select name="hotel_type">
                        <option value="">-- Chọn loại --</option>
                        <option value="Khách sạn" <?= $hotel['hotel_type'] == "Khách sạn" ? "selected" : "" ?>>
                            Khách sạn
                        </option>
                        <option value="Resort" <?= $hotel['hotel_type'] == "Resort" ? "selected" : "" ?>>
                            Resort
                        </option>
                        <option value="Homestay" <?= $hotel['hotel_type'] == "Homestay" ? "selected" : "" ?>>
                            Homestay
                        </option>
                        <option value="Villa" <?= $hotel['hotel_type'] == "Villa" ? "selected" : "" ?>>
                            Villa
                        </option>
                        <option value="Bungalow" <?= $hotel['hotel_type'] == "Bungalow" ? "selected" : "" ?>>
                            Bungalow
                        </option>
                        <option value="Nhà nghỉ" <?= $hotel['hotel_type'] == "Nhà nghỉ" ? "selected" : "" ?>>
                            Nhà nghỉ
                        </option>

                    </select>

                </div>

                <div class="col">

                    <label>Số sao</label>

                    <select name="star_rating">

                        <?php for ($i = 1; $i <= 5; $i++) { ?>

                            <option
                                value="<?= $i ?>"
                                <?= $hotel['star_rating'] == $i ? 'selected' : '' ?>>
                                <?= $i ?> Sao
                            </option>

                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="row">

                <div class="col">

                    <label>Địa chỉ</label>

                    <input
                        type="text"
                        name="address"
                        value="<?= htmlspecialchars($hotel['address']) ?>">
                </div>

                <div class="col">
                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($hotel['email']) ?>">
                </div>

            </div>
            <div class="row">

                <div class="col">
                    <label>Website</label>
                    <input
                        type="text"
                        name="website"
                        value="<?= htmlspecialchars($hotel['website']) ?>">
                </div>

                <div class="col">
                    <label>Google Map</label>
                    <input
                        type="text"
                        name="map_link"
                        value="<?= htmlspecialchars($hotel['map_link']) ?>">
                </div>

            </div>
            <h3 style="margin:30px 0 15px;">
                📞 Danh sách liên hệ
            </h3>

            <div id="contact-list">

                <?php
                $sqlPhone = mysqli_query(
                    $conn,
                    "
SELECT *
FROM contacts
WHERE object_type='hotel'
AND object_id='$hotel_id'
ORDER BY sort_order,id
"
                );

                $index = 0;

                while ($phone = mysqli_fetch_assoc($sqlPhone)) {
                ?>

                    <div class="contact-item">

                        <select name="contact_title[]">
                            <option value="Hotline" <?= $phone['contact_name'] == "Hotline" ? "selected" : "" ?>>Hotline</option>
                            <option value="Lễ tân" <?= $phone['contact_name'] == "Lễ tân" ? "selected" : "" ?>>Lễ tân</option>
                            <option value="Giám đốc" <?= $phone['contact_name'] == "Giám đốc" ? "selected" : "" ?>>Giám đốc</option>
                            <option value="Đặt phòng" <?= $phone['contact_name'] == "Đặt phòng" ? "selected" : "" ?>>Đặt phòng</option>
                            <option value="Kinh doanh" <?= $phone['contact_name'] == "Kinh doanh" ? "selected" : "" ?>>Kinh doanh</option>

                        </select>

                        <input
                            type="text"
                            name="contact_phone[]"
                            value="<?= htmlspecialchars($phone['phone']) ?>"
                            placeholder="Số điện thoại">

                        <input
                            type="hidden"
                            name="contact_public[]"
                            value="<?= $phone['is_public'] ?>">

                        <label>

                            <input
                                type="checkbox"
                                <?= $phone['is_public'] ? 'checked' : '' ?>
                                onchange="this.parentNode.previousElementSibling.value=this.checked?1:0">
                            Công khai

                        </label>

                        <button
                            type="button"
                            onclick="this.parentNode.remove()">

                            ❌

                        </button>

                    </div>

                <?php
                    $index++;
                }
                ?>

            </div>

            <button
                type="button"
                class="btn-add-phone"
                onclick="addContact()">
                + Thêm số điện thoại
            </button>
            <div class="row" style="margin-top:25px;">
                <div class="col">
                    <label>Số phòng</label>

                    <input
                        type="number"
                        name="total_rooms"
                        value="<?= $hotel['total_rooms'] ?>">
                </div>

            </div>

            <div class="image-box">

                <label>Ảnh hiện tại</label>

                <?php

                if (!empty($hotel['image'])) {
                    $img = "../../../../" . $hotel['image'];
                } else {
                    $img = "../../../../assets/images/hotels/default.jpg";
                }

                ?>

                <img
                    src="<?= $img ?>"
                    id="preview"
                    class="preview">

                <label style="margin-top:18px;">
                    Chọn ảnh mới
                </label>

                <input
                    type="file"
                    name="image"
                    accept="image/*"
                    onchange="previewImage(this)">

            </div>
            <div style="margin-top:35px;display:flex;gap:15px;">

                <button
                    type="submit"
                    name="update"
                    class="btn btn-save">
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

    <script>
        function previewImage(input) {

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {

                    document.getElementById("preview").src = e.target.result;

                }

                reader.readAsDataURL(input.files[0]);

            }
        }

        function addContact() {

            let html = `
                <div class="contact-item">

                <select name="contact_title[]">

                <option>Hotline</option>
                <option>Lễ tân</option>
                <option>Giám đốc</option>
                <option>Đặt phòng</option>
                <option>Kinh doanh</option>

                </select>

                <input
                type="text"
                name="contact_phone[]"
                placeholder="Số điện thoại">

                <input
                type="hidden"
                name="contact_public[]"
                value="1">

                <label>

                <input
                type="checkbox"
                checked
                onchange="this.parentNode.previousElementSibling.value=this.checked?1:0">

                Công khai

                </label>

                <button
                type="button"
                onclick="this.parentNode.remove()">

                ❌

                </button>

                </div>
                `;

            document
                .getElementById("contact-list")
                .insertAdjacentHTML("beforeend", html);

        }
    </script>
</body>

</html>