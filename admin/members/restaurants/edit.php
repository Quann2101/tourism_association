<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../../../login.php");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../login.php");
    exit();
}

require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../vendor/autoload.php';

use Smalot\PdfParser\Parser;

$id = (int)$_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT *
    FROM restaurants
    WHERE restaurant_id = $id"
);

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Không tìm thấy nhà hàng.");
}
/*PHÂN QUYỀN*/

$current_user = $_SESSION['user_id'];
$current_role = $_SESSION['role'];

if (
    $current_role != "admin" &&
    $row['user_id'] != $current_user
) {
    die("Bạn không có quyền chỉnh sửa nhà hàng này.");
}

$image = $row['image'] ?? "";

if (isset($_POST['submit'])) {
    $map_link = $_POST['map_link'];
    $restaurant_name      = mysqli_real_escape_string($conn, $_POST['restaurant_name']);
    $address              = mysqli_real_escape_string($conn, $_POST['address']);
    $phone                = mysqli_real_escape_string($conn, $_POST['phone']);
    $email                = mysqli_real_escape_string($conn, $_POST['email']);
    $cuisine_type         = mysqli_real_escape_string($conn, $_POST['cuisine_type']);
    $capacity             = (int)$_POST['capacity'];
    $menu                 = mysqli_real_escape_string($conn, $_POST['menu']);
    $set_menu             = mysqli_real_escape_string($conn, $_POST['set_menu']);
    $deposit_policy       = mysqli_real_escape_string($conn, $_POST['deposit_policy']);
    $cancellation_policy  = mysqli_real_escape_string($conn, $_POST['cancellation_policy']);
    $status               = mysqli_real_escape_string($conn, $_POST['status']);

    /*Upload ảnh mới*/
    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {
        $uploadDir = __DIR__ . "/../../../uploads/restaurants/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = pathinfo(
            $_FILES['image']['name'],
            PATHINFO_EXTENSION
        );

        $imageName = time() . "." . $ext;

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $uploadDir . $imageName
        );

        $image = "uploads/restaurants/" . $imageName;
    }

    /*Upload Menu PDF*/
    if (
        isset($_FILES['menu_pdf']) &&
        $_FILES['menu_pdf']['error'] == 0
    ) {
        $menuDir = __DIR__ . "/../../../uploads/menus/";

        if (!is_dir($menuDir)) {
            mkdir($menuDir, 0777, true);
        }
        $pdfName = "restaurant_" . $id . ".pdf";
        $pdfPath = $menuDir . $pdfName;
        move_uploaded_file(
            $_FILES['menu_pdf']['tmp_name'],
            $pdfPath
        );

        /*Đọc PDF*/

        $parser = new Parser();
        $pdf = $parser->parseFile($pdfPath);
        $text = $pdf->getText();
        $lines = preg_split("/\r\n|\n|\r/", $text);

        /* Xóa menu cũ */

        mysqli_query(
            $conn,
            "DELETE FROM restaurant_menu
            WHERE restaurant_id='$id'"
        );

        foreach ($lines as $line) {

            $line = trim($line);

            if ($line == "") {
                continue;
            }

            if (
                preg_match(
                    '/^(.*?)(\d[\d\.\,]*)\s*(VNĐ|VND|đ)?$/iu',
                    $line,
                    $match
                )
            ) {

                $dish = trim($match[1]);

                $price = preg_replace(
                    '/[^0-9]/',
                    '',
                    $match[2]
                );

                /* bỏ số thứ tự */

                $dish = preg_replace(
                    '/^\d+[\.\)]?\s*/',
                    '',
                    $dish
                );

                /* bỏ dấu ..... */

                $dish = preg_replace(
                    '/\.{2,}/',
                    '',
                    $dish
                );

                $dish = trim($dish);

                if (
                    $dish == "" ||
                    strlen($dish) < 2
                ) {
                    continue;
                }

                $dish_safe = mysqli_real_escape_string(
                    $conn,
                    $dish
                );

                $check = mysqli_query(
                    $conn,
                    "SELECT menu_id
             FROM restaurant_menu
             WHERE restaurant_id='$id'
             AND dish_name='$dish_safe'"
                );

                if (mysqli_num_rows($check) == 0) {

                    $sql = "

            INSERT INTO restaurant_menu
            (
                restaurant_id,
                dish_name,
                price
            )

            VALUES
            (
                '$id',
                '$dish_safe',
                '$price'
            )

            ";
                    mysqli_query($conn, $sql);

                    echo "✔ $dish_safe - $price <br>";
                }
            }
        }
    }
    /*Update Nhà hàng*/
    mysqli_query(
        $conn,
        "UPDATE restaurants SET
        restaurant_name='$restaurant_name',
        address='$address',
        phone='$phone',
        email='$email',
        cuisine_type='$cuisine_type',
        image='$image',
        capacity='$capacity',
        menu='$menu',
        set_menu='$set_menu',
        deposit_policy='$deposit_policy',
        map_link='$map_link',
        cancellation_policy='$cancellation_policy',
        status='$status'
        WHERE restaurant_id=$id"
    );
    
    if ($_SESSION['role'] == "admin") {
        header("Location:index.php");
    } else {
        header("Location:../my_business.php");
    }
    exit();
}

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Cập nhật Nhà hàng</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            padding: 40px;
        }

        .container {
            width: 900px;
            margin: auto;
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
        }

        h2 {
            text-align: center;
            color: #fd7e14;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: .3s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #fd7e14;
            box-shadow: 0 0 8px rgba(253, 126, 20, .25);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .preview {
            width: 220px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            display: block;
        }

        input[type=file] {
            padding: 8px;
            background: #fafafa;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-save {
            background: #28a745;
            color: white;
            border: none;
            padding: 13px 28px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            transition: .3s;
        }

        .btn-save:hover {
            background: #218838;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 8px;
            transition: .3s;
        }

        .btn-back:hover {
            background: #545b62;
        }

        .note {
            margin-top: 8px;
            color: #666;
            font-size: 13px;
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
        <h2>🍽 Cập nhật Nhà hàng</h2>
        <form
            method="POST"
            enctype="multipart/form-data">

            <div class="form-group">
                <label>Tên nhà hàng</label>
                <input
                    type="text"
                    name="restaurant_name"
                    value="<?= $row['restaurant_name'] ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <input
                    type="text"
                    name="address"
                    value="<?= $row['address'] ?>">
            </div>

            <div class="form-group">
                <label>Google Maps (Embed)</label>

                <textarea
                    name="map_link"
                    rows="4"><?= htmlspecialchars($row['map_link']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input
                    type="text"
                    name="phone"
                    value="<?= $row['phone'] ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?= $row['email'] ?>">
            </div>

            <div class="form-group">
                <label>Loại hình ẩm thực</label>
                <input
                    type="text"
                    name="cuisine_type"
                    value="<?= $row['cuisine_type'] ?>">
            </div>

            <div class="form-group">
                <label>Sức chứa</label>
                <input
                    type="number"
                    name="capacity"
                    value="<?= $row['capacity'] ?>">
            </div>

            <div class="form-group">
                <label>Ảnh hiện tại</label>
                <?php
                if (!empty($row['image'])) {
                    $preview = "../../../" . $row['image'];
                } else {
                    $preview = "../../../assets/images/restaurants/default.jpg";
                }
                ?>

                <img
                    src="<?= $preview ?>"
                    class="preview">

                <label>Đổi ảnh mới</label>
                <input
                    type="file"
                    name="image"
                    accept="image/*">

                <div class="note">
                    Không chọn nếu muốn giữ ảnh cũ.
                </div>

            </div>

            <div class="form-group">
                <label>Menu mô tả</label>
                <textarea
                    name="menu"><?= $row['menu'] ?></textarea>
            </div>

            <div class="form-group">
                <label>Upload Menu PDF</label>
                <input
                    type="file"
                    name="menu_pdf"
                    accept=".pdf">

                <div class="note">
                    Nếu upload PDF mới,
                    toàn bộ món ăn cũ sẽ được cập nhật lại.
                </div>

            </div>
            <div class="form-group">
                <label>Set Menu</label>
                <textarea
                    name="set_menu"><?= $row['set_menu'] ?></textarea>
            </div>

            <div class="form-group">
                <label>Chính sách đặt cọc</label>
                <textarea
                    name="deposit_policy"><?= $row['deposit_policy'] ?></textarea>
            </div>

            <div class="form-group">
                <label>Chính sách hủy</label>

                <textarea
                    name="cancellation_policy"><?= $row['cancellation_policy'] ?></textarea>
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
                        value="Tạm ngưng"
                        <?= $row['status'] == "Tạm ngưng" ? "selected" : "" ?>>
                        Tạm ngưng
                    </option>
                </select>

            </div>
            <div class="button-group">
                <button
                    type="submit"
                    name="submit"
                    class="btn-save">
                    💾 Lưu thay đổi
                </button>

                <?php
                $back = ($_SESSION['role'] == 'admin')
                    ? "index.php"
                    : "../my_business.php";
                ?>

                <a href="<?= $back ?>" class="btn-back">
                    ← Quay lại
                </a>
            </div>
        </form>
    </div>

    <script>
        const imageInput = document.querySelector('input[name="image"]');
        const preview = document.querySelector('.preview');
        imageInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                preview.src = URL.createObjectURL(
                    e.target.files[0]
                );
            }
        });
    </script>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>