<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../index.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';

/*Duyệt đơn*/
if (isset($_GET['approve'])) {
    $request_id = (int)$_GET['approve'];
    $request = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT *
             FROM member_requests
             WHERE id='$request_id'"
        )
    );

    if ($request) {

        $user_id = (int)$request['user_id'];

        $business_name = mysqli_real_escape_string(
            $conn,
            $request['business_name']
        );

        $address = mysqli_real_escape_string(
            $conn,
            $request['address']
        );

        $phone = mysqli_real_escape_string(
            $conn,
            $request['phone']
        );

        $member_type = $request['member_type'];

        $business_id = 0;

        /*NHÀ HÀNG*/
        if ($member_type == "restaurant") {

            $sql = "
        INSERT INTO restaurants
        (
            user_id,
            restaurant_name,
            address,
            phone,
            status
        )
        VALUES
        (
            '$user_id',
            '$business_name',
            '$address',
            '$phone',
            'Hoạt động'
        )
        ";

            if (!mysqli_query($conn, $sql)) {
                die(mysqli_error($conn));
            }

            $business_id = mysqli_insert_id($conn);
        }

        /*KHÁCH SẠN*/ elseif ($member_type == "hotel") {
            $sql = "
        INSERT INTO hotels
        (
            user_id,
            hotel_name,
            address,
            phone,
            status
        )
        VALUES
        (
            '$user_id',
            '$business_name',
            '$address',
            '$phone',
            'Hoạt động'
        )
        ";

            if (!mysqli_query($conn, $sql)) {
                die(mysqli_error($conn));
            }

            $business_id = mysqli_insert_id($conn);
        }

        /*LỮ HÀNH*/ elseif ($member_type == "travel") {
            $sql = "
        INSERT INTO travel_agencies
        (
            user_id,
            agency_name,
            address,
            phone,
            status
        )
        VALUES
        (
            '$user_id',
            '$business_name',
            '$address',
            '$phone',
            'Hoạt động'
        )
        ";

            if (!mysqli_query($conn, $sql)) {
                die(mysqli_error($conn));
            }

            $business_id = mysqli_insert_id($conn);
        }

        /*KHU VUI CHƠI*/ elseif ($member_type == "attraction") {

            $sql = "
        INSERT INTO attractions
        (
            user_id,
            attraction_name,
            address,
            status
        )
        VALUES
        (
            '$user_id',
            '$business_name',
            '$address',
            'Hoạt động'
        )
        ";

            if (!mysqli_query($conn, $sql)) {
                die(mysqli_error($conn));
            }

            $business_id = mysqli_insert_id($conn);
        }

        /*Cập nhật quyền hội viên*/

        mysqli_query(
            $conn,
            "
        UPDATE users
        SET role='member'
        WHERE id='$user_id'
        "
        );

        /*Cập nhật đơn đăng ký*/
        mysqli_query(
            $conn,
            "
            UPDATE member_requests
            SET
                status='approved',
                approved_business_id='$business_id'
            WHERE id='$request_id'
            "
        );
        header("Location: member_requests.php");
        exit();
    }
}

/*Từ chối đơn*/
if (isset($_GET['reject'])) {

    $request_id = (int)$_GET['reject'];

    mysqli_query(
        $conn,
        "UPDATE member_requests
         SET status='rejected'
         WHERE id='$request_id'"
    );

    header("Location: member_requests.php");
    exit();
}

$sql = "
    SELECT
    mr.*,
    u.username

    FROM member_requests mr

    JOIN users u
    ON mr.user_id = u.id

    ORDER BY mr.id DESC
    ";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đơn đăng ký hội viên</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #007bff;
            color: white;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        .btn {
            padding: 8px 12px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
        }

        .approve {
            background: #28a745;
        }

        .reject {
            background: #dc3545;
        }

        .btn-back {
            display: inline-block;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            padding: 12px 22px;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(13, 110, 253, .25);
            transition: .3s;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, .35);
        }
    </style>
</head>

<body>

    <h2>Đơn đăng ký hội viên</h2>
    <a href="dashboard.php" class="btn-back">
        ← Quay lại Dashboard
    </a>
    <table>
        <tr>
            <th>Người dùng</th>
            <th>Đơn vị</th>
            <th>Loại hội viên</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Mô tả</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['username'] ?></td>
                <td><?= $row['business_name'] ?></td>
                <td><?= $row['member_type'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['address'] ?></td>
                <td><?= $row['description'] ?></td>
                <td><?= strtoupper($row['status']) ?></td>
                <td>
                    <?php if ($row['status'] == 'pending'): ?>
                        <a
                            href="?approve=<?= $row['id'] ?>"
                            class="btn approve">
                            Duyệt
                        </a>
                        <a
                            href="?reject=<?= $row['id'] ?>"
                            class="btn reject">
                            Từ chối
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>