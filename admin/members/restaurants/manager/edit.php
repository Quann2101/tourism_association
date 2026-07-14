<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Không tìm thấy nhà hàng.");
}

$restaurant_id = (int)$_GET['id'];

$sql = "
SELECT *
FROM restaurants
WHERE restaurant_id='$restaurant_id'
AND user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Bạn không có quyền chỉnh sửa.");
}

$restaurant = mysqli_fetch_assoc($result);

$message = "";

if (isset($_POST['update'])) {

    $restaurant_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['restaurant_name'])
    );

    $address = mysqli_real_escape_string(
        $conn,
        trim($_POST['address'])
    );

    $email = mysqli_real_escape_string(
        $conn,
        trim($_POST['email'])
    );

    $map_link = mysqli_real_escape_string(
        $conn,
        trim($_POST['map_link'])
    );

    $cuisine_type = mysqli_real_escape_string(
        $conn,
        trim($_POST['cuisine_type'])
    );

    $capacity = (int)$_POST['capacity'];

    $deposit_policy = mysqli_real_escape_string(
        $conn,
        trim($_POST['deposit_policy'])
    );

    $cancellation_policy = mysqli_real_escape_string(
        $conn,
        trim($_POST['cancellation_policy'])
    );

    $image = $restaurant['image'];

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

        $filename = "uploads/restaurants/restaurant_" .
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
                !empty($restaurant['image']) &&
                file_exists("../../../../" . $restaurant['image'])
            ) {
                unlink("../../../../" . $restaurant['image']);
            }

            $image = $filename;
        }
    }

    $update = "
    UPDATE restaurants SET
    image='$image',
    map_link='$map_link',
    restaurant_name='$restaurant_name',
    address='$address',
    email='$email',
    cuisine_type='$cuisine_type',
    capacity='$capacity',
    deposit_policy='$deposit_policy',
    cancellation_policy='$cancellation_policy'
    WHERE restaurant_id='$restaurant_id'
    AND user_id='$user_id'
    ";

    if (mysqli_query($conn, $update)) {

        mysqli_query(
            $conn,
            "
            DELETE FROM contacts
            WHERE object_type='restaurant'
            AND object_id='$restaurant_id'
            "
        );

        if (isset($_POST['contact_phone'])) {

            foreach ($_POST['contact_phone'] as $i => $phone) {

                $phone = trim($phone);

                if ($phone == "") {
                    continue;
                }

                $title = mysqli_real_escape_string(
                    $conn,
                    $_POST['contact_title'][$i]
                );

                $phone = mysqli_real_escape_string(
                    $conn,
                    $phone
                );

                $public =
                    isset($_POST['contact_public'][$i])
                    ? 1 : 0;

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
                    'restaurant',
                    '$restaurant_id',
                    '$title',
                    '$phone',
                    '$public',
                    '$i'
                    )
                    "
                );
            }
        }

        $message = "Cập nhật thành công.";

        $restaurant = mysqli_fetch_assoc(
            mysqli_query(
                $conn,
                "
                SELECT *
                FROM restaurants
                WHERE restaurant_id='$restaurant_id'
                "
            )
        );
    } else {

        $message = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Cập nhật nhà hàng</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Segoe UI;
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
            color: #ea580c;
            margin-bottom: 25px;
        }

        .message {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .col {
            flex: 1;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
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

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .preview {
            width: 260px;
            height: 170px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #ddd;
            display: block;
            margin-bottom: 15px;
        }

        .image-box {
            display: flex;
            gap: 25px;
            align-items: flex-start;
            margin-top: 20px;
            margin-bottom: 25px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .contact-item select {
            width: 170px;
        }

        .contact-item input[type=text] {
            flex: 1;
        }

        .contact-item label {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            white-space: nowrap;
        }

        .contact-item button {
            padding: 9px 14px;
            border: none;
            background: #dc3545;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-add {
            margin-top: 10px;
            background: #198754;
            color: #fff;
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .action {
            margin-top: 35px;
            display: flex;
            gap: 15px;
        }

        .btn-save {
            background: #ea580c;
            color: #fff;
            padding: 13px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-back {
            background: #6b7280;
            color: #fff;
            padding: 13px 24px;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>
            🍽 Cập nhật thông tin nhà hàng
        </h2>

        <?php
        if ($message != "") {
        ?>
            <div class="message">
                <?= $message ?>
            </div>
        <?php
        }
        ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="row">

                <div class="col">

                    <label>Tên nhà hàng</label>

                    <input
                        type="text"
                        name="restaurant_name"
                        required
                        value="<?= htmlspecialchars($restaurant['restaurant_name']) ?>">

                </div>

                <div class="col">

                    <label>Loại ẩm thực</label>

                    <input
                        type="text"
                        name="cuisine_type"
                        value="<?= htmlspecialchars($restaurant['cuisine_type']) ?>">

                </div>

                <div class="col">

                    <label>Sức chứa</label>

                    <input
                        type="number"
                        name="capacity"
                        value="<?= $restaurant['capacity'] ?>">

                </div>

            </div>

            <div class="row">

                <div class="col">

                    <label>Địa chỉ</label>

                    <input
                        type="text"
                        name="address"
                        value="<?= htmlspecialchars($restaurant['address']) ?>">

                </div>

                <div class="col">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($restaurant['email']) ?>">

                </div>

            </div>

            <div class="row">

                <div class="col">

                    <label>Google Map</label>

                    <input
                        type="text"
                        name="map_link"
                        value="<?= htmlspecialchars($restaurant['map_link']) ?>">

                </div>

            </div>

            <h3 style="margin:25px 0 15px;">
                📞 Danh sách liên hệ
            </h3>

            <div id="contact-list">

                <?php

                $sqlPhone = mysqli_query(
                    $conn,
                    "
SELECT *
FROM contacts
WHERE object_type='restaurant'
AND object_id='$restaurant_id'
ORDER BY sort_order,id
"
                );

                while ($phone = mysqli_fetch_assoc($sqlPhone)) {
                ?>

                    <div class="contact-item">

                        <select name="contact_title[]">

                            <option value="Hotline" <?= $phone['contact_name'] == "Hotline" ? "selected" : "" ?>>Hotline</option>

                            <option value="Quản lý" <?= $phone['contact_name'] == "Quản lý" ? "selected" : "" ?>>Quản lý</option>

                            <option value="Lễ tân" <?= $phone['contact_name'] == "Lễ tân" ? "selected" : "" ?>>Lễ tân</option>

                            <option value="Đặt bàn" <?= $phone['contact_name'] == "Đặt bàn" ? "selected" : "" ?>>Đặt bàn</option>

                            <option value="Bếp" <?= $phone['contact_name'] == "Bếp" ? "selected" : "" ?>>Bếp</option>

                        </select>

                        <input
                            type="text"
                            name="contact_phone[]"
                            value="<?= htmlspecialchars($phone['phone']) ?>"
                            placeholder="Số điện thoại">

                        <label>

                            <input
                                type="checkbox"
                                name="contact_public[<?= $phone['sort_order'] ?>]"
                                <?= $phone['is_public'] ? 'checked' : '' ?>>

                            Công khai

                        </label>

                        <button
                            type="button"
                            onclick="this.parentNode.remove()">

                            ❌

                        </button>

                    </div>

                <?php
                }
                ?>

            </div>

            <button
                type="button"
                class="btn-add"
                onclick="addContact()">

                + Thêm số điện thoại

            </button>
            <div class="row" style="margin-top:30px;">

                <div class="col">

                    <label>Chính sách đặt cọc</label>

                    <textarea
                        name="deposit_policy"
                        placeholder="Ví dụ: Đặt cọc 30% giá trị hóa đơn..."><?= htmlspecialchars($restaurant['deposit_policy']) ?></textarea>

                </div>

            </div>

            <div class="row">

                <div class="col">

                    <label>Chính sách hủy</label>

                    <textarea
                        name="cancellation_policy"
                        placeholder="Ví dụ: Hủy trước 24 giờ được hoàn cọc..."><?= htmlspecialchars($restaurant['cancellation_policy']) ?></textarea>

                </div>

            </div>

            <div class="image-box">

                <div>

                    <label>Ảnh đại diện</label>

                    <?php

                    if (!empty($restaurant['image'])) {

                        $img = "../../../../" . $restaurant['image'];
                    } else {

                        $img = "../../../../assets/images/restaurants/default.jpg";
                    }

                    ?>

                    <img
                        src="<?= $img ?>"
                        id="preview"
                        class="preview">

                </div>

                <div style="flex:1;">

                    <label>Chọn ảnh mới</label>

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        onchange="previewImage(this)">

                    <p style="margin-top:15px;color:#777;font-size:14px;line-height:1.7;">
                        • Ảnh này sẽ là ảnh đại diện của nhà hàng.<br>
                        • Các ảnh khác quản lý trong mục <b>Thư viện ảnh</b>.
                    </p>

                </div>

            </div>

            <div class="action">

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

    <script>
        function previewImage(input) {

            if (input.files && input.files[0]) {

                let reader = new FileReader();

                reader.onload = function(e) {

                    document
                        .getElementById("preview")
                        .src = e.target.result;

                }

                reader.readAsDataURL(input.files[0]);

            }

        }

        function addContact() {
            let index = document.querySelectorAll(".contact-item").length;
            let html = `
    <div class="contact-item">

        <select name="contact_title[]">

            <option value="Hotline">Hotline</option>

            <option value="Quản lý">Quản lý</option>

            <option value="Lễ tân">Lễ tân</option>

            <option value="Đặt bàn">Đặt bàn</option>

            <option value="Bếp">Bếp</option>

        </select>

        <input
        type="text"
        name="contact_phone[]"
        placeholder="Số điện thoại">

        <label>

            <input
            type="checkbox"
            name="contact_public[` + index + `]"
            checked>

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