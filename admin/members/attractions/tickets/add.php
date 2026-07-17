<?php
session_start();
require_once "../../../../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$attractions = mysqli_query($conn, "
SELECT attraction_id,attraction_name
FROM attractions
WHERE user_id='$user_id'
ORDER BY attraction_name
");

if (mysqli_num_rows($attractions) == 0) {
    die("Bạn chưa có khu vui chơi.");
}

if (isset($_POST['save'])) {

    $attraction_id = (int)$_POST['attraction_id'];

    $check = mysqli_query($conn, "
    SELECT attraction_id
    FROM attractions
    WHERE attraction_id='$attraction_id'
    AND user_id='$user_id'
    LIMIT 1
    ");

    if (mysqli_num_rows($check) == 0) {
        die("Khu vui chơi không hợp lệ.");
    }

    $ticket_name = mysqli_real_escape_string($conn, $_POST['ticket_name']);
    $ticket_type = mysqli_real_escape_string($conn, $_POST['ticket_type']);
    $price = (float)$_POST['price'];
    $age_group = mysqli_real_escape_string($conn, $_POST['age_group']);
    $valid_time = mysqli_real_escape_string($conn, $_POST['valid_time']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $image = "";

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
    INSERT INTO attraction_tickets
    (
    attraction_id,
    ticket_name,
    ticket_type,
    price,
    age_group,
    valid_time,
    image,
    status
    )
    VALUES
    (
    '$attraction_id',
    '$ticket_name',
    '$ticket_type',
    '$price',
    '$age_group',
    '$valid_time',
    '$image',
    '$status'
    )
    ");

    echo "<script>
    alert('Thêm giá vé thành công');
    location.href='index.php?attraction_id=" . $attraction_id . "';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thêm giá vé</title>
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
            font-size: 28px;
            color: #0d6efd;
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
        }

        .button-group {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-save,
        .btn-back {
            width: 130px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .25s;
        }

        .btn-save {
            background: #0d6efd;
            border: none;
            color: #fff;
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

        }
    </style>
</head>

<body>

    <div class="container">

        <div class="form-box">

            <h2>🎫 Thêm giá vé</h2>

            <form
                method="POST"
                enctype="multipart/form-data">

                <div class="row">

                    <div class="form-group">
                        <label>Khu vui chơi</label>

                        <select name="attraction_id" required>

                            <?php
                            mysqli_data_seek($attractions, 0);

                            while ($a = mysqli_fetch_assoc($attractions)) {
                            ?>

                                <option value="<?= $a['attraction_id'] ?>">
                                    <?= htmlspecialchars($a['attraction_name']) ?>
                                </option>

                            <?php } ?>

                        </select>
                    </div>
                    <div class="form-group">

                        <label>Tên vé</label>

                        <input
                            type="text"
                            name="ticket_name"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Loại vé</label>

                        <input
                            type="text"
                            name="ticket_type"
                            placeholder="Ví dụ: Vé thường">

                    </div>

                </div>

                <div class="row">

                    <div class="form-group">

                        <label>Giá vé (VNĐ)</label>

                        <input
                            type="number"
                            name="price"
                            min="0"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Đối tượng</label>

                        <select name="age_group">

                            <option value="Người lớn">
                                Người lớn
                            </option>

                            <option value="Trẻ em">
                                Trẻ em
                            </option>

                            <option value="Mọi đối tượng">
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
                            placeholder="Ví dụ: Tất cả các ngày">
                    </div>

                    <div class="form-group">
                        <label>Trạng thái</label>

                        <select name="status">

                            <option value="Hoạt động">
                                Hoạt động
                            </option>

                            <option value="Ngừng bán">
                                Ngừng bán
                            </option>

                        </select>
                    </div>

                </div>

                <div class="form-group">

                    <label>Ảnh vé</label>

                    <input
                        type="file"
                        name="image"
                        accept="image/*">
                </div>

                <div class="button-group">

                    <button
                        type="submit"
                        name="save"
                        class="btn-save">
                        💾 Lưu
                    </button>

                    <a
                        href="index.php?attraction_id=<?= $attraction_id ?>"
                        class="btn-back">
                        ⬅ Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>