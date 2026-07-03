<?php

require_once '../../../config/database.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM attractions
WHERE attraction_id='$id'"
);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Đặt vé</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #eef2f7;
            padding: 40px;
        }

        .box {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .1);
        }

        h2 {
            color: #17a2b8;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .ticket-row {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 22px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 20px;
        }

        .btn-save {
            background: #28a745;
            color: white;
        }

        .btn-back {
            background: #007bff;
            color: white;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            opacity: .9;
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
    <div class="box">
        <h2>
            🎟 Đặt vé - <?= $row['attraction_name'] ?>
        </h2>

        <form>

            <div class="form-group">

                <label>Họ tên</label>

                <input
                    type="text"
                    placeholder="Nhập họ tên">

            </div>

            <div class="form-group">

                <label>Số điện thoại</label>

                <input
                    type="text"
                    placeholder="Nhập số điện thoại">

            </div>

            <div class="ticket-row">

                <div class="form-group">

                    <label>Người lớn</label>

                    <input
                        type="number"
                        value="1">
                </div>

                <div class="form-group">

                    <label>Trẻ em</label>
                    <input
                        type="number"
                        value="0">
                </div>

            </div>

            <div class="form-group">

                <label>Ngày tham quan</label>
                <input type="date">
            </div>

            <div class="form-group">

                <label>Khung giờ</label>

                <select>

                    <option>Sáng</option>
                    <option>Chiều</option>
                    <option>Tối</option>
                </select>
            </div>

            <button
                class="btn btn-save">
                Xác nhận đặt vé
            </button>

            <a
                href="view.php?id=<?= $id ?>"
                class="btn btn-back">
                ← Quay lại
            </a>
        </form>
    </div>
<?php include '../../uploads/translate.php'; ?>
</body>
</html>