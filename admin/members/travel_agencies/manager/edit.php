<?php
session_start();
require_once "../../../../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

$sql = "
SELECT *
FROM travel_agencies
WHERE agency_id='$id'
AND user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy công ty.");
}

$row = mysqli_fetch_assoc($result);
?>
<?php

if (isset($_POST['update'])) {

    $agency_name = mysqli_real_escape_string($conn, $_POST['agency_name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $representative = mysqli_real_escape_string($conn, $_POST['representative']);
    $license_number = mysqli_real_escape_string($conn, $_POST['license_number']);
    $business_type = mysqli_real_escape_string($conn, $_POST['business_type']);
    $map_link = mysqli_real_escape_string($conn, $_POST['map_link']);

    $image = $row['image'];

    if (!empty($_FILES['image']['name'])) {

        $folder = "../../../../uploads/travel/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $file = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $file
        );

        $image = "uploads/travel/" . $file;
    }

    mysqli_query($conn, "
        UPDATE travel_agencies SET
        image='$image',
        agency_name='$agency_name',
        address='$address',
        phone='$phone',
        email='$email',
        website='$website',
        representative='$representative',
        license_number='$license_number',
        business_type='$business_type',
        map_link='$map_link'
        WHERE agency_id='$id'
        ");

    echo "<script>
        alert('Cập nhật thành công');
        window.location.href='manager/index.php';
        </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Cập nhật công ty lữ hành</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: #eef2f7;
            padding: 35px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .form-box {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .form-box h2 {
            color: #0d6efd;
            margin-bottom: 35px;
            font-size: 24px;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 15px;
            transition: .25s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
        }

        textarea {
            resize: vertical;
            line-height: 1.6;
        }

        /* Địa chỉ */
        textarea[name="address"] {
            min-height: 110px;
        }

        /* Google Maps */
        textarea[name="map_link"] {
            min-height: 170px;
            word-break: break-all;
            white-space: pre-wrap;
        }

        /* Website nếu dài */
        input[name="website"] {
            word-break: break-all;
        }

        img {
            width: 220px;
            max-width: 100%;
            border-radius: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
        }

        input[type=file] {
            border: none;
            padding: 0;
        }

        .button-group {
            display: flex;
            justify-content: flex-start;
            /* căn trái */
            align-items: center;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save,
        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 120px;
            /* nhỏ lại */
            height: 42px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .25s;
        }

        .btn-save {
            background: #0d6efd;
            color: #fff;
            border: none;
        }

        .btn-save:hover {
            background: #0b5ed7;
        }

        .btn-back {
            background: #6c757d;
            color: #fff;
        }

        .btn-back:hover {
            background: #5c636a;
        }

        @media(max-width:900px) {

            .row {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .form-box {
                padding: 25px;
            }

            .button-group {
                justify-content: center;
                flex-wrap: wrap;
            }

            .btn-save,
            .btn-back {
                width: 100%;
            }

        }
    </style>

</head>

<body>
    <div class="container">

        <div class="form-box">
            <h2>
                📝 Cập nhật công ty lữ hành
            </h2>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="row">

                    <div class="form-group">
                        <label>Tên công ty</label>

                        <input
                            type="text"
                            name="agency_name"
                            value="<?= htmlspecialchars($row['agency_name']) ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Loại hình</label>

                        <input
                            type="text"
                            name="business_type"
                            value="<?= htmlspecialchars($row['business_type']) ?>">
                    </div>

                </div>

                <div class="row">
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

                </div>

                <div class="row">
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

                </div>

                <div class="form-group">

                    <label>Website</label>

                    <input
                        type="text"
                        name="website"
                        value="<?= htmlspecialchars($row['website']) ?>">
                </div>

                <div class="form-group">

                    <label>Địa chỉ</label>

                    <textarea
                        name="address"
                        rows="3"><?= htmlspecialchars($row['address']) ?></textarea>
                </div>

                <div class="form-group">

                    <label>Google Maps</label>

                    <textarea
                        name="map_link"
                        rows="4"><?= htmlspecialchars($row['map_link']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Ảnh đại diện</label>
                    <br>

                    <?php
                    if (!empty($row['image'])) {
                    ?>

                        <img
                            src="../../../../<?= $row['image'] ?>"
                            style="width:180px;border-radius:10px;margin-bottom:15px;">
                    <?php
                    }
                    ?>

                    <input
                        type="file"
                        name="image">
                </div>

                <div class="button-group">
                    <button
                        type="submit"
                        name="update"
                        class="btn-save">
                        💾 Cập nhật
                    </button>

                    <a
                        href="manager/index.php"
                        class="btn-back">
                        ⬅ Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>