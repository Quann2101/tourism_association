<?php

include '../../config/database.php';

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM news
    WHERE news_id='$id'"
);

header("Location:index.php");
exit();