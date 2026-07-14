<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

if (!isset($_GET['ids']) || empty($_GET['ids'])) {
    header("Location:index.php");
    exit();
}

$ids = explode(",", $_GET['ids']);

foreach ($ids as $id) {

    $id = (int)$id;

    $check = mysqli_query($conn, "
    SELECT
        rm.menu_id,
        rm.image,
        rm.restaurant_id
    FROM restaurant_menu rm
    JOIN restaurants r
        ON rm.restaurant_id = r.restaurant_id
    WHERE
        rm.menu_id='$id'
        AND r.user_id='$user_id'
    LIMIT 1
    ");

    if (mysqli_num_rows($check) == 0) {
        continue;
    }

    $row = mysqli_fetch_assoc($check);

    if (
        !empty($row['image']) &&
        file_exists("../../../../" . $row['image'])
    ) {

        unlink("../../../../" . $row['image']);
    }

    mysqli_query($conn, "
    DELETE
    FROM restaurant_menu
    WHERE menu_id='$id'
    ");

    $restaurant_id = $row['restaurant_id'];

    mysqli_query($conn, "
    UPDATE restaurants
    SET total_food = (

        SELECT COUNT(*)

        FROM restaurant_menu

        WHERE restaurant_id='$restaurant_id'

    )

    WHERE restaurant_id='$restaurant_id'
    ");
}

header("Location:index.php");
exit();
