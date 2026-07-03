<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /tourism_association/login/login.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';
include __DIR__ . '/../uploads/translate.php';
$user_id = $_SESSION['user_id'];

$message = "";
$error = "";

$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if (isset($_POST['save'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $avatar_sql = "";
    $password_sql = "";

    if (!empty($_FILES['avatar']['name'])) {

        $file_name = time() . "_" . basename($_FILES['avatar']['name']);

        $target = __DIR__ . "/../uploads/avatars/" . $file_name;

        move_uploaded_file(
            $_FILES['avatar']['tmp_name'],
            $target
        );

        $avatar_sql = ", avatar='$file_name'";
    }

    $old_password = trim($_POST['old_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (
        !empty($old_password) ||
        !empty($new_password) ||
        !empty($confirm_password)
    ) {

        if ($old_password != $user['password']) {

            $error = "Mật khẩu cũ không chính xác";
        } elseif ($new_password != $confirm_password) {

            $error = "Mật khẩu xác nhận không khớp";
        } elseif (strlen($new_password) < 6) {

            $error = "Mật khẩu mới phải từ 6 ký tự";
        } else {
            $password_sql = ", password='$new_password'";
        }
    }

    if ($error == "") {
        $update_sql = "
            UPDATE users
            SET
                email='$email',
                phone='$phone'
                $avatar_sql
                $password_sql
            WHERE id='$user_id'
        ";

        mysqli_query($conn, $update_sql);
        $message = "Cập nhật thành công";
        $result = mysqli_query(
            $conn,
            "SELECT * FROM users WHERE id='$user_id'"
        );
        $user = mysqli_fetch_assoc($result);
    }
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa thông tin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .container {
            width: 900px;
            max-width: 95%;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .1);
        }

        .header {
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: white;
            text-align: center;
            padding: 30px;
        }

        .content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        .avatar-preview {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ddd;
            margin-bottom: 15px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            font-weight: bold;
        }

        .btn-save {
            background: #2563eb;
        }

        .btn-back {
            background: #16a34a;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 20px;
            margin: 25px 0 15px;
            color: #2563eb;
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
        <div class="header">
            <h2>Chỉnh sửa thông tin cá nhân</h2>
        </div>

        <div class="content">

            <?php if ($message != ""): ?>
                <div class="success">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error != ""): ?>
                <div class="error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="section-title">
                    Ảnh đại diện
                </div>

                <?php if (!empty($user['avatar'])): ?>

                    <img
                        src="/tourism_association/uploads/avatars/<?php echo $user['avatar']; ?>"
                        class="avatar-preview">

                <?php else: ?>

                    <img
                        src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&size=200"
                        class="avatar-preview">

                <?php endif; ?>

                <div class="form-group">
                    <input type="file" name="avatar">
                </div>

                <div class="section-title">
                    Thông tin liên hệ
                </div>

                <div class="form-group">
                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>

                <div class="form-group">
                    <label>Số điện thoại</label>

                    <input
                        type="text"
                        name="phone"
                        value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>

                <div class="section-title">
                    Đổi mật khẩu
                </div>

                <div class="form-group">
                    <label>Mật khẩu cũ</label>
                    <input
                        type="password"
                        name="old_password">
                </div>

                <div class="form-group">
                    <label>Mật khẩu mới</label>
                    <input
                        type="password"
                        name="new_password">
                </div>

                <div class="form-group">
                    <label>Nhập lại mật khẩu mới</label>
                    <input
                        type="password"
                        name="confirm_password">
                </div>

                <button
                    type="submit"
                    name="save"
                    class="btn btn-save">
                    Lưu thay đổi
                </button>

                <a
                    href="profile.php"
                    class="btn btn-back">
                    Quay lại
                </a>
            </form>
        </div>
    </div>
</body>

</html>