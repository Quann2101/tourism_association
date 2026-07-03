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
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Thiếu ID khách sạn.");
}

$id = (int)$_GET['id'];
$user_id = (int)$_SESSION['user_id'];

/*Admin được xóa mọi khách sạn*/
if ($_SESSION['role'] == 'admin') {

    mysqli_query(
        $conn,
        "DELETE FROM hotels
         WHERE hotel_id = '$id'"
    );

}
/*Hội viên chỉ được xóa khách sạn của chính mình*/
else {

    mysqli_query(
        $conn,
        "DELETE FROM hotels
         WHERE hotel_id = '$id'
         AND user_id = '$user_id'"
    );

}

/*Quay lại đúng trang*/
if ($_SESSION['role'] == 'admin') {
    header("Location: index.php");
} else {
    header("Location: my_hotel.php");
}

exit();