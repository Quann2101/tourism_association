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
SELECT t.*
FROM attraction_tickets t
INNER JOIN attractions a
ON t.attraction_id=a.attraction_id
WHERE t.ticket_id='$id'
AND a.user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy vé.");
}

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $ticket_name = mysqli_real_escape_string($conn, $_POST['ticket_name']);
    $ticket_type = mysqli_real_escape_string($conn, $_POST['ticket_type']);
    $price = (float)$_POST['price'];
    $age_group = mysqli_real_escape_string($conn, $_POST['age_group']);
    $valid_time = mysqli_real_escape_string($conn, $_POST['valid_time']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $image = $row['image'];

    if (!empty($_FILES['image']['name'])) {

        $folder = "../../../../uploads/tickets/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $file = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $file
        );

        $image = "uploads/tickets/" . $file;
    }

    mysqli_query($conn, "
UPDATE attraction_tickets SET
image='$image',
ticket_name='$ticket_name',
ticket_type='$ticket_type',
price='$price',
age_group='$age_group',
valid_time='$valid_time',
status='$status'
WHERE ticket_id='$id'
");

    echo "<script>
alert('Cập nhật thành công');
location.href='index.php?attraction_id=" . $row['attraction_id'] . "';
</script>";

    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Cập nhật giá vé</title>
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
            max-width: 1050px;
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
            font-size: 28px;
            margin-bottom: 35px;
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
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            transition: .25s;
            background: #fff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        input[type=file] {
            padding: 10px;
            border: none;
        }

        img {
            width: 240px;
            max-width: 100%;
            border-radius: 12px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            display: block;
        }

        .button-group {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-save,
        .btn-back {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 130px;
            height: 44px;
            border-radius: 10px;
            font-size: 15px;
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

            body {
                padding: 20px;
            }

            .form-box {
                padding: 25px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .button-group {
                flex-wrap: wrap;
            }

            .btn-save,
            .btn-back {
                width: 100%;
            }

            img {
                width: 100%;
            }

        }
    </style>
</head>

<body>

    <div class="container">

        <div class="form-box">

            <h2>🎫 Cập nhật giá vé</h2>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="row">

                    <div class="form-group">

                        <label>Tên vé</label>

                        <input
                            type="text"
                            name="ticket_name"
                            value="<?= htmlspecialchars($row['ticket_name']) ?>"
                            required>
                    </div>

                    <div class="form-group">

                        <label>Loại vé</label>

                        <input
                            type="text"
                            name="ticket_type"
                            value="<?= htmlspecialchars($row['ticket_type']) ?>">
                    </div>

                </div>

                <div class="row">

                    <div class="form-group">

                        <label>Giá vé (VNĐ)</label>

                        <input
                            type="number"
                            name="price"
                            value="<?= $row['price'] ?>"
                            min="0"
                            required>
                    </div>

                    <div class="form-group">

                        <label>Đối tượng</label>

                        <select name="age_group">

                            <option
                                value="Người lớn"
                                <?= $row['age_group'] == "Người lớn" ? "selected" : "" ?>>
                                Người lớn
                            </option>

                            <option
                                value="Trẻ em"
                                <?= $row['age_group'] == "Trẻ em" ? "selected" : "" ?>>
                                Trẻ em
                            </option>

                            <option
                                value="Mọi đối tượng"
                                <?= $row['age_group'] == "Mọi đối tượng" ? "selected" : "" ?>>
                                Mọi đối tượng
                            </option>

                        </select>

                    </div>

                </div>

                <div class="row">

                    <div class="form-group">

                        <label>Thời gian áp dụng</label>

                        <input
                            type="text"
                            name="valid_time"
                            value="<?= htmlspecialchars($row['valid_time']) ?>">
                    </div>

                    <div class="form-group">

                        <label>Trạng thái</label>

                        <select name="status">

                            <option
                                value="Hoạt động"
                                <?= $row['status'] == "Hoạt động" ? "selected" : "" ?>>
                                Hoạt động
                            </option>

                            <option
                                value="Ngừng hoạt động"
                                <?= $row['status'] == "Ngừng hoạt động" ? "selected" : "" ?>>
                                Ngừng hoạt động
                            </option>

                        </select>

                    </div>

                </div>

                <div class="form-group">

                    <label>Ảnh vé</label>

                    <?php
                    if (!empty($row['image'])) {
                    ?>

                        <img
                            src="../../../../<?= $row['image'] ?>"
                            style="width:220px;border-radius:12px;margin-bottom:15px;border:1px solid #ddd;">
                    <?php } ?>

                    <input
                        type="file"
                        name="image"
                        accept="image/*">

                </div>

                <div class="button-group">

                    <button
                        type="submit"
                        name="update"
                        class="btn-save">
                        💾 Cập nhật
                    </button>

                    <a
                        href="index.php?attraction_id=<?= $row['attraction_id'] ?>"
                        class="btn-back">
                        ⬅ Quay lại
                    </a>

                </div>
            </form>
        </div>
    </div>
</body>

</html>