<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

require_once __DIR__ . "/../../config/database.php";

$user_id = (int)$_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "
    SELECT *
    FROM member_requests
    WHERE user_id='$user_id'
    AND status='approved'
    LIMIT 1
    "
);

if (mysqli_num_rows($result) == 0) {

    echo "
    <script>
        alert('Bạn chưa có doanh nghiệp được duyệt!');
        history.back();
    </script>
    ";

    exit();
}

$request = mysqli_fetch_assoc($result);

$member_type = $request['member_type'];
$business_id = (int)$request['approved_business_id'];

switch ($member_type) {

    case "restaurant":
        header("Location: restaurants/my_restaurant.php");
        exit();

    case "hotel":
        header("Location: hotels/my_hotel.php");
        exit();

    case "travel":
        header("Location: travel_agencies/my_travel.php");
        exit();

    case "attraction":
        header("Location: attractions/my_attraction.php");
        exit();

    default:
        die("Loại hội viên không hợp lệ!");
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý doanh nghiệp</title>
    <style>
        body {
            font-family: Segoe UI;
            background: #eef2f7;
            margin: 0;
        }

        .container {
            width: 1000px;
            margin: 40px auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            padding: 35px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        .card a {
            text-decoration: none;
            color: #222;
            font-size: 25px;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-top: 40px;
            padding: 14px 22px;
            background: #0d6efd;
            color: white;
            border-radius: 10px;
            text-decoration: none;
        }
    </style>
</head>
</html>