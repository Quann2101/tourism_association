<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

if (!isset($_GET['ids']) || $_GET['ids'] == "") {
    header("Location:index.php");
    exit();
}

$ids = explode(",", $_GET['ids']);

foreach ($ids as $id) {

    $id = (int)$id;

    // Lấy ảnh
    $result = mysqli_query($conn, "
        SELECT image
        FROM hotel_rooms
        WHERE room_id='$id'
    ");

    if ($row = mysqli_fetch_assoc($result)) {

        if (!empty($row['image'])) {

            $file = "../../../../" . $row['image'];

            if (file_exists($file)) {
                unlink($file);
            }
        }
    }

    mysqli_query($conn, "
        DELETE FROM hotel_rooms
        WHERE room_id='$id'
    ");
}

header("Location:index.php");
exit();
