<?php
require_once '../../../config/database.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM restaurants
WHERE restaurant_id='$id'"
);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Đặt bàn</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6f9;
            padding: 30px;
        }

        .box {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
        }

        button {
            padding: 12px 20px;
            border: none;
            background: #28a745;
            color: white;
            border-radius: 8px;
            cursor: pointer;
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
            🍽 Đặt bàn - <?= $row['restaurant_name'] ?>
        </h2>

        <form>

            <input type="text" placeholder="Họ tên">

            <input type="text" placeholder="Số điện thoại">

            <input type="number" placeholder="Số lượng khách">

            <input type="date">

            <input type="time">

            <button>
                Xác nhận đặt bàn
            </button>
        </form>
    </div>
<?php include $_SERVER['DOCUMENT_ROOT'].'/tourism_association/uploads/translate.php'; ?>
</body>
</html>