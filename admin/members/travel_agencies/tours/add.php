<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$agencyList = mysqli_query($conn, "
SELECT agency_id,agency_name
FROM travel_agencies
WHERE user_id='$user_id'
ORDER BY agency_name
");

if (mysqli_num_rows($agencyList) == 0) {
    die("Bạn chưa có công ty lữ hành.");
}

if (isset($_GET['agency_id'])) {
    $agency_id = (int)$_GET['agency_id'];
} else {
    mysqli_data_seek($agencyList, 0);
    $first = mysqli_fetch_assoc($agencyList);
    $agency_id = $first['agency_id'];
}

if (isset($_POST['save'])) {

    $agency_id = (int)$_POST['agency_id'];

    $tour_name = mysqli_real_escape_string($conn, $_POST['tour_name']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $departure_place = mysqli_real_escape_string($conn, $_POST['departure_place']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $transport = mysqli_real_escape_string($conn, $_POST['transport']);
    $price = (float)$_POST['price'];
    $max_people = (int)$_POST['max_people'];
    $departure_date = $_POST['departure_date'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $image = "";

    if (!empty($_FILES['image']['name'])) {

        $folder = "../../../../uploads/travel_tours/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $file = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $file
        );

        $image = "uploads/travel_tours/" . $file;
    }

    mysqli_query($conn, "
        INSERT INTO travel_tours(
        agency_id,
        tour_name,
        destination,
        departure_place,
        duration,
        transport,
        price,
        max_people,
        departure_date,
        description,
        image,
        status
        )
        VALUES(
        '$agency_id',
        '$tour_name',
        '$destination',
        '$departure_place',
        '$duration',
        '$transport',
        '$price',
        '$max_people',
        '$departure_date',
        '$description',
        '$image',
        '$status'
        )
        ");

    echo "<script>
        alert('Thêm tour thành công');
        location='index.php?agency_id=$agency_id';
        </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Thêm tour</title>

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
            line-height: 1.6;
            min-height: 120px;
        }

        input[type=file] {
            border: none;
            padding: 0;
        }

        .button-group {
            display: flex;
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
            height: 42px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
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
            <h2>🚌 Thêm tour du lịch</h2>
            <form method="POST" enctype="multipart/form-data">
                <select name="agency_id" required>

                    <?php
                    mysqli_data_seek($agencyList, 0);

                    while ($agency = mysqli_fetch_assoc($agencyList)) {
                    ?>

                        <option
                            value="<?= $agency['agency_id'] ?>"
                            <?= $agency['agency_id'] == $agency_id ? "selected" : ""; ?>>

                            <?= htmlspecialchars($agency['agency_name']) ?>

                        </option>

                    <?php } ?>
                </select>

                <div class="row">
                    <div class="form-group">
                        <label>Tên tour</label>

                        <input
                            type="text"
                            name="tour_name"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Điểm đến</label>

                        <input
                            type="text"
                            name="destination">
                    </div>

                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Nơi khởi hành</label>

                        <input
                            type="text"
                            name="departure_place">
                    </div>

                    <div class="form-group">
                        <label>Thời gian</label>

                        <input
                            type="text"
                            name="duration"
                            placeholder="Ví dụ: 3 ngày 2 đêm">
                    </div>

                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Phương tiện</label>

                        <input
                            type="text"
                            name="transport">
                    </div>

                    <div class="form-group">

                        <label>Ngày khởi hành</label>

                        <input
                            type="date"
                            name="departure_date">
                    </div>

                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Giá tour</label>

                        <input
                            type="number"
                            name="price"
                            min="0">
                    </div>

                    <div class="form-group">
                        <label>Số khách tối đa</label>
                        <input
                            type="number"
                            name="max_people"
                            min="1">

                    </div>

                </div>

                <div class="form-group">
                    <label>Mô tả tour</label>

                    <textarea
                        name="description"
                        rows="6"></textarea>
                </div>

                <div class="form-group">
                    <label>Ảnh đại diện</label>

                    <input
                        type="file"
                        name="image">
                </div>

                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status">

                        <option value="Hoạt động">
                            Hoạt động
                        </option>

                        <option value="Ngừng hoạt động">
                            Ngừng hoạt động
                        </option>

                    </select>

                </div>

                <div class="button-group">
                    <button
                        type="submit"
                        name="save"
                        class="btn-save">
                        💾 Lưu
                    </button>

                    <a
                        href="index.php?agency_id=<?= $agency_id ?>"
                        class="btn-back">
                        ⬅ Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>