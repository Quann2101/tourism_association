<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';

$message = "";

if (isset($_POST['submit'])) {

    $user_id = $_SESSION['user_id'];

    $business_name = mysqli_real_escape_string(
        $conn,
        $_POST['business_name']
    );

    $member_type = mysqli_real_escape_string(
        $conn,
        $_POST['member_type']
    );

    $address = mysqli_real_escape_string(
        $conn,
        $_POST['address']
    );

    $phone = mysqli_real_escape_string(
        $conn,
        $_POST['phone']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );


    $check = mysqli_query(
        $conn,
        "SELECT *
         FROM member_requests
         WHERE user_id='$user_id'
         AND status='pending'"
    );

    if (mysqli_num_rows($check) > 0) {

        $message = "Bạn đã có đơn đang chờ duyệt!";
    } else {

        mysqli_query(
            $conn,
            "INSERT INTO member_requests(
                user_id,
                business_name,
                member_type,
                address,
                phone,
                description
            )
            VALUES(
                '$user_id',
                '$business_name',
                '$member_type',
                '$address',
                '$phone',
                '$description'
            )"
        );
        $message = "Gửi đơn đăng ký thành công!";
    }
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng ký hội viên</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
        }

        .container {
            width: 700px;
            max-width: 95%;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2563eb;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .message {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #2563eb;
            font-weight: 600;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>📋 Đăng ký trở thành Hội viên</h2>

        <?php if ($message != ""): ?>
            <div class="message">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Tên đơn vị / doanh nghiệp</label>
                <input
                    type="text"
                    name="business_name"
                    required>
            </div>

            <div class="form-group">
                <label>Loại hội viên</label>
                <select
                    name="member_type"
                    required>
                    <option value="">-- Chọn loại --</option>
                    <option value="restaurant">
                        🍽 Nhà hàng
                    </option>
                    <option value="hotel">
                        🏨 Khách sạn
                    </option>
                    <option value="attraction">
                        🎡 Khu vui chơi
                    </option>
                    <option value="travel">
                        🚌 Lữ hành
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Số điện thoại liên hệ</label>
                <input
                    type="text"
                    name="phone"
                    required>
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <textarea
                    name="address"
                    required></textarea>
            </div>

            <div class="form-group">
                <label>Mô tả hoạt động</label>
                <textarea
                    name="description"></textarea>
            </div>

            <button
                type="submit"
                name="submit"
                class="btn">
                Gửi đơn đăng ký
            </button>
        </form>
        <br>
        <a
            href="profile.php"
            class="back">
            ← Quay lại hồ sơ
        </a>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>