<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "tourism_association";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $dbname
);

if (!$conn) {
    die("Lỗi kết nối: " . mysqli_connect_error());
}