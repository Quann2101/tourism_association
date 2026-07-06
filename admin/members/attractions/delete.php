<?php
session_start();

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

if (!isset($_GET['ids']) || empty($_GET['ids'])) {
    die("Không có dữ liệu cần xóa.");
}

$user_id = (int)$_SESSION['user_id'];

// Lấy danh sách ID
$ids = explode(",", $_GET['ids']);

foreach ($ids as $id) {

    $id = (int)$id;

    // Lấy tên ảnh để xóa file
    if ($_SESSION['role'] == "admin") {

        $result = mysqli_query(
            $conn,
            "SELECT image
             FROM attractions
             WHERE attraction_id=$id"
        );
    } else {

        $result = mysqli_query(
            $conn,
            "SELECT image
             FROM attractions
             WHERE attraction_id=$id
             AND user_id=$user_id"
        );
    }

    if ($row = mysqli_fetch_assoc($result)) {

        if (!empty($row['image'])) {

            $file = "../../../uploads/attractions/" . $row['image'];

            if (file_exists($file)) {
                unlink($file);
            }
        }
    }

    // Xóa dữ liệu
    if ($_SESSION['role'] == "admin") {

        mysqli_query(
            $conn,
            "DELETE FROM attractions
             WHERE attraction_id=$id"
        );
    } else {

        mysqli_query(
            $conn,
            "DELETE FROM attractions
             WHERE attraction_id=$id
             AND user_id=$user_id"
        );
    }
}

// Quay lại
if ($_SESSION['role'] == "admin") {
    header("Location:index.php");
} else {
    header("Location:my_attraction.php");
}

exit();
