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
SELECT travel_tours.*
FROM travel_tours
INNER JOIN travel_agencies
ON travel_tours.agency_id=travel_agencies.agency_id
WHERE travel_tours.tour_id='$id'
AND travel_agencies.user_id='$user_id'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Không tìm thấy tour.");
}

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $tour_name = mysqli_real_escape_string($conn, $_POST['tour_name']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $departure_place = mysqli_real_escape_string($conn, $_POST['departure_place']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $transport = mysqli_real_escape_string($conn, $_POST['transport']);
    $price = (float)$_POST['price'];
    $max_people = (int)$_POST['max_people'];
    $departure_date = mysqli_real_escape_string($conn, $_POST['departure_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $image = $row['image'];

    if (!empty($_FILES['image']['name'])) {

        $folder = "../../../../uploads/tours/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $file = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $file
        );

        $image = "uploads/tours/" . $file;
    }

    mysqli_query($conn, "
        UPDATE travel_tours SET
        tour_name='$tour_name',
        destination='$destination',
        departure_place='$departure_place',
        duration='$duration',
        transport='$transport',
        price='$price',
        max_people='$max_people',
        departure_date='$departure_date',
        description='$description',
        status='$status',
        image='$image'
        WHERE tour_id='$id'
        ");

    echo "<script>
        alert('Cập nhật tour thành công');
        location.href='index.php';
        </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Cập nhật tour</title>
    <link rel="stylesheet" href="../../../../assets/css/form.css">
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
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .form-box h2 {
            color: #0d6efd;
            margin-bottom: 35px;
            font-size: 26px;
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
            border-radius: 10px;
            font-size: 15px;
            transition: .25s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .15);
        }

        textarea {
            min-height: 140px;
            resize: vertical;
            line-height: 1.6;
        }

        img {
            width: 260px;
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
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save,
        .btn-back {
            width: 120px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            }

            .form-box {
                padding: 25px;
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

            <h2>🚌 Cập nhật tour du lịch</h2>

            <form method="POST" enctype="multipart/form-data">

                <div class="row">

                    <div class="form-group">
                        <label>Tên tour</label>
                        <input
                            type="text"
                            name="tour_name"
                            required
                            value="<?= htmlspecialchars($row['tour_name']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Điểm đến</label>
                        <input
                            type="text"
                            name="destination"
                            value="<?= htmlspecialchars($row['destination']) ?>">
                    </div>

                </div>

                <div class="row">

                    <div class="form-group">
                        <label>Nơi khởi hành</label>
                        <input
                            type="text"
                            name="departure_place"
                            value="<?= htmlspecialchars($row['departure_place']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Thời gian</label>
                        <input
                            type="text"
                            name="duration"
                            value="<?= htmlspecialchars($row['duration']) ?>">
                    </div>

                </div>

                <div class="row">

                    <div class="form-group">
                        <label>Phương tiện</label>
                        <input
                            type="text"
                            name="transport"
                            value="<?= htmlspecialchars($row['transport']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Ngày khởi hành</label>
                        <input
                            type="date"
                            name="departure_date"
                            value="<?= htmlspecialchars($row['departure_date']) ?>">
                    </div>

                </div>

                <div class="row">

                    <div class="form-group">
                        <label>Giá tour</label>
                        <input
                            type="number"
                            name="price"
                            value="<?= $row['price'] ?>">
                    </div>

                    <div class="form-group">
                        <label>Số khách tối đa</label>
                        <input
                            type="number"
                            name="max_people"
                            value="<?= $row['max_people'] ?>">
                    </div>

                </div>

                <div class="form-group">
                    <label>Mô tả tour</label>
                    <textarea
                        name="description"><?= htmlspecialchars($row['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status">
                        <option value="Hoạt động" <?= $row['status'] == "Hoạt động" ? " selected" : ""; ?>>Hoạt động</option>
                        <option value="Ngừng hoạt động" <?= $row['status'] == "Ngừng hoạt động" ? " selected" : ""; ?>>Ngừng hoạt động</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Ảnh tour</label>

                    <?php
                    if (!empty($row['image'])) {
                    ?>
                        <img src="../../../../<?= $row['image'] ?>">
                    <?php
                    }
                    ?>
                    <input type="file" name="image">
                </div>

                <div class="button-group">

                    <button
                        type="submit"
                        name="update"
                        class="btn-save">
                        💾 Cập nhật
                    </button>

                    <a
                        href="index.php"
                        class="btn-back">
                        ⬅ Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>