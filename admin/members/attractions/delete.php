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
    die("Thiếu ID");
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

if ($_SESSION['role'] == 'admin') {

    mysqli_query(
        $conn,
        "DELETE FROM attractions
         WHERE attraction_id=$id"
    );

    header("Location:index.php");

} else {

    mysqli_query(
        $conn,
        "DELETE FROM attractions
         WHERE attraction_id=$id
         AND user_id=$user_id"
    );

    header("Location:my_attraction.php");

}

exit();