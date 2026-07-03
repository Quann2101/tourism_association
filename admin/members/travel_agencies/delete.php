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

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

if ($_SESSION['role'] == 'admin') {

    mysqli_query(
        $conn,
        "DELETE FROM travel_agencies
         WHERE agency_id = $id"
    );

    header("Location:index.php");

} else {

    mysqli_query(
        $conn,
        "DELETE FROM travel_agencies
         WHERE agency_id = $id
         AND user_id = $user_id"
    );

    header("Location:my_travel.php");

}

exit();