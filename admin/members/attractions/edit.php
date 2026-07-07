<?php
require_once '../../../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    (
        $_SESSION['role'] != 'admin' &&
        $_SESSION['role'] != 'member'
    )
) {
    header("Location:index.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$user_id = $_SESSION['user_id'];

$tab = $_GET['tab'] ?? "basic";

if ($_SESSION['role'] == "admin") {

    $sql = "
        SELECT *
        FROM attractions
        WHERE attraction_id=$id
    ";
} else {

    $sql = "
        SELECT *
        FROM attractions
        WHERE attraction_id=$id
        AND user_id=$user_id
    ";
}

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

if (!$row) {

    die("Không tìm thấy khu vui chơi.");
}

$row['map_link'] = $row['map_link'] ?? "";

/*CẬP NHẬT*/
if (isset($_POST['submit'])) {
    $attraction_name = $_POST['attraction_name'];
    $address = $_POST['address'];
    $adult_ticket = $_POST['adult_ticket'];
    $child_ticket = $_POST['child_ticket'];
    $open_time = $_POST['open_time'];
    $close_time = $_POST['close_time'];
    $capacity = $_POST['capacity'];
    $attraction_type = $_POST['attraction_type'];
    $status = $_POST['status'];
    $map_link = $_POST['map_link'] ?? "";
    $image = $row['image'];

    if (!empty($_FILES['image']['name'])) {

        $folder = "../../../uploads/attractions/";

        if (!is_dir($folder)) {

            mkdir($folder, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $folder . $filename
        );

        $image = "uploads/attractions/" . $filename;
    }

    $sql = "
        UPDATE attractions SET
        image='$image',
        attraction_name='$attraction_name',
        address='$address',
        adult_ticket='$adult_ticket',
        child_ticket='$child_ticket',
        open_time='$open_time',
        close_time='$close_time',
        capacity='$capacity',
        attraction_type='$attraction_type',
        status='$status'
    ";

    $check = mysqli_query(

        $conn,
        "SHOW COLUMNS FROM attractions LIKE 'map_link'"
    );

    if (mysqli_num_rows($check) > 0) {

        $sql .= ", map_link='$map_link'";
    }

    $sql .= " WHERE attraction_id=$id";

    if ($_SESSION['role'] != "admin") {

        $sql .= " AND user_id=$user_id";
    }

    mysqli_query($conn, $sql);

    if ($_SESSION['role'] == "admin") {

        echo "<script>
        window.location='index.php';
    </script>";
    } else {

        echo "<script>
        window.location='my_attraction.php?action=update';
    </script>";
    }

    exit();
}

$title = "Cập nhật khu vui chơi";

include "../../layouts/header.php";
include "../../layouts/sidebar.php";

?>
<style>
    .page-box {
        max-width: 1100px;
        margin: 30px auto;
    }

    .page-title {
        font-size: 32px;
        color: #17a2b8;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .tabs {
        display: flex;
        margin-bottom: 20px;
        border-bottom: 2px solid #eee;
    }

    .tab {
        padding: 15px 30px;
        font-weight: bold;
        cursor: pointer;
        background: #f7f7f7;
        border-radius: 12px 12px 0 0;
        margin-right: 8px;
    }

    .tab.active {
        background: #17a2b8;
        color: #fff;
    }

    .form-card {
        background: #fff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
    }

    .form-section {
        display: none;
    }

    .form-section.active {
        display: block;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    input,
    textarea,
    select {
        width: 100%;
        padding: 13px;
        border: 1px solid #ddd;
        border-radius: 10px;
        font-size: 15px;
    }

    textarea {
        resize: none;
        height: 100px;
    }

    .preview {
        width: 250px;
        border-radius: 12px;
        margin-bottom: 12px;
        display: block;
        border: 1px solid #ddd;
    }

    .btn-group {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }

    .btn-save {
        background: #28a745;
        color: #fff;
        border: none;
        padding: 13px 25px;
        border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-back {
        background: #6c757d;
        color: #fff;
        text-decoration: none;
        padding: 13px 25px;
        border-radius: 10px;
    }
</style>

<div class="page-box">

    <h2 class="page-title">
        📝 Cập nhật khu vui chơi
    </h2>

    <div class="tabs">

        <div class="tab <?= $tab == 'basic' ? 'active' : '' ?>"
            onclick="location.href='my_attraction.php?action=edit&id=<?= $id ?>&tab=basic'">
            Thông tin cơ bản
        </div>

        <div class="tab <?= $tab == 'service' ? 'active' : '' ?>"
            onclick="location.href='my_attraction.php?action=edit&id=<?= $id ?>&tab=service'">
            Thông tin dịch vụ
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-card">

            <div id="tab1" class="form-section <?= $tab == 'basic' ? 'active' : '' ?>">

                <div class="form-group">
                    <label>Tên khu vui chơi</label>

                    <input
                        type="text"
                        name="attraction_name"
                        value="<?= htmlspecialchars($row['attraction_name']) ?>">
                </div>

                <div class="form-group">

                    <label>Ảnh hiện tại</label>

                    <?php
                    if (!empty($row['image'])) {

                        if (file_exists("../../../uploads/attractions/" . $row['image'])) {
                            $image = "../../../uploads/attractions/" . $row['image'];
                        } elseif (file_exists("../../../" . $row['image'])) {
                            $image = "../../../" . $row['image'];
                        } else {
                            $image = "../../../assets/images/attractions/default.jpg";
                        }
                    } else {

                        $image = "../../../assets/images/attractions/default.jpg";
                    }
                    ?>

                    <img
                        src="<?= $image ?>"
                        class="preview">

                    <input
                        type="file"
                        name="image">

                </div>

                <div class="form-group">

                    <label>Địa chỉ</label>

                    <input
                        type="text"
                        name="address"
                        value="<?= htmlspecialchars($row['address']) ?>">

                </div>

                <div class="form-group">

                    <label>Google Maps</label>

                    <textarea
                        name="map_link"><?= htmlspecialchars($row['map_link']) ?></textarea>

                </div>

            </div>
            <div id="tab2" class="form-section <?= $tab == 'service' ? 'active' : '' ?>">

                <div class="form-group">
                    <label>Giá vé người lớn</label>

                    <input
                        type="number"
                        name="adult_ticket"
                        value="<?= $row['adult_ticket'] ?>">
                </div>

                <div class="form-group">
                    <label>Giá vé trẻ em</label>

                    <input
                        type="number"
                        name="child_ticket"
                        value="<?= $row['child_ticket'] ?>">
                </div>

                <div class="form-group">
                    <label>Giờ mở cửa</label>

                    <input
                        type="time"
                        name="open_time"
                        value="<?= $row['open_time'] ?>">
                </div>

                <div class="form-group">
                    <label>Giờ đóng cửa</label>

                    <input
                        type="time"
                        name="close_time"
                        value="<?= $row['close_time'] ?>">
                </div>

                <div class="form-group">
                    <label>Sức chứa</label>

                    <input
                        type="number"
                        name="capacity"
                        value="<?= $row['capacity'] ?>">
                </div>

                <div class="form-group">
                    <label>Loại hình</label>

                    <input
                        type="text"
                        name="attraction_type"
                        value="<?= htmlspecialchars($row['attraction_type']) ?>">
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
            </div>

            <div class="btn-group">

                <button
                    class="btn-save"
                    type="submit"
                    name="submit">
                    💾 Cập nhật
                </button>

                <a
                    href="update.php"
                    class="btn-back">
                    ← Quay lại
                </a>
            </div>
        </div>
    </form>
</div>

<?php
include "../../layouts/footer.php";
?>

<?php
include "../../../uploads/translate.php";
?>