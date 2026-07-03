<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /tourism_association/login/login.php");
    exit();
}


require_once __DIR__ . '/../config/database.php';
include __DIR__ . '/../uploads/translate.php';
$user_id = $_SESSION['user_id'];

if (isset($_POST['update'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $sql_update = "
        UPDATE users
        SET email='$email',
            phone='$phone'
        WHERE id='$user_id'
    ";

    mysqli_query($conn, $sql_update);
}

$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thông tin cá nhân</title>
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
            width: 900px;
            max-width: 95%;
            margin: 40px auto;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .1);
        }

        .profile-header {
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: white;
            text-align: center;
            padding: 40px 30px;
        }

        .avatar {
            width: 150px;
            height: 150px;
            margin: 0 auto 15px;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .2);
            background: white;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .default-avatar {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 60px;
            color: #2563eb;
        }

        .profile-header h2 {
            margin-top: 10px;
            margin-bottom: 5px;
            font-size: 30px;
        }

        .profile-header p {
            opacity: .9;
        }

        .profile-body {
            padding: 30px;
        }

        .info-box {
            background: #f8fafc;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-left: 5px solid #2563eb;
        }

        .label {
            font-weight: 700;
            color: #333;
        }

        .actions {
            margin-top: 25px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-edit {
            background: #0ea5e9;
        }

        .btn-home {
            background: #16a34a;
        }

        .btn-logout {
            background: #dc2626;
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
        <div class="profile-header">
            <div class="avatar"> <?php if (!empty($user['avatar'])): ?> <img src="/tourism_association/uploads/avatars/<?php echo $user['avatar']; ?>" alt="Avatar"> <?php else: ?> <div class="default-avatar"> 👤 </div> <?php endif; ?> </div>
            <h2><?php echo htmlspecialchars($user['username']); ?></h2>
            <p> Vai trò: <?php echo strtoupper($user['role']); ?> </p>
        </div>
        <div class="profile-body">
            <div class="info-box"> <span class="label">Email:</span> <?php echo !empty($user['email']) ? htmlspecialchars($user['email']) : 'Chưa cập nhật'; ?> </div>
            <div class="info-box"> <span class="label">Số điện thoại:</span> <?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Chưa cập nhật'; ?> </div>
            <div class="info-box"> <span class="label">Ngày tham gia:</span> <?php echo $user['created_at']; ?> </div>
            <div class="info-box">
                <span class="label">Trạng thái hội viên:</span>
                <?php

                if ($user['role'] == 'member') {

                    echo "✅ Đã là hội viên";
                } else {

                    $checkRequest = mysqli_query(
                        $conn,
                        "SELECT *
             FROM member_requests
             WHERE user_id='$user_id'
             ORDER BY id DESC
             LIMIT 1"
                    );

                    if (mysqli_num_rows($checkRequest) > 0) {
                        $request = mysqli_fetch_assoc($checkRequest);
                        if ($request['status'] == 'pending') {
                            echo "⏳ Đang chờ duyệt";
                        } elseif ($request['status'] == 'rejected') {
                            echo "❌ Đã bị từ chối";
                        }
                    } else {
                        echo "Chưa đăng ký";
                    }
                }
                ?>
            </div>

            <div class="actions">
                <a href="edit_profile.php" class="btn btn-edit">
                    ✏️ Sửa thông tin
                </a>
                <?php
                $checkRequest = mysqli_query(
                    $conn,
                    "SELECT *
         FROM member_requests
         WHERE user_id='$user_id'
         AND status='pending'"
                );
                if (
                    $user['role'] == 'user' &&
                    mysqli_num_rows($checkRequest) == 0
                ):
                ?>

                    <a href="member_request.php" class="btn btn-home">
                        📋 Đăng ký hội viên
                    </a>
                <?php endif; ?>
                <a href="/tourism_association/index.php" class="btn btn-home">
                    🏠 Trang chủ
                </a>
                <a href="logout.php" class="btn btn-logout">
                    🚪 Đăng xuất
                </a>
            </div>
        </div>
    </div>
</body>

</html>