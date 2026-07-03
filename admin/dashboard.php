<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login/login.php");
    exit();
}

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
) {

    header("Location: /tourism_association/index.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';

$hotels = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM hotels")
);

$restaurants = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM restaurants")
);

$attractions = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM attractions")
);

$travel_agencies = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM travel_agencies")
);

$totalMembers =
    $hotels['total'] +
    $restaurants['total'] +
    $attractions['total'] +
    $travel_agencies['total'];

$totalEvents = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM events")
);

$totalNews = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM news")
);

$totalTourism = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tourism")
);

$totalFoods = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM foods")
);

$totalGallery = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM gallery")
);

$totalPayments = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(amount) AS total
         FROM payments
         WHERE status='Đã thanh toán'"
    )
);

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f5f5f5;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #343a40;
            color: white;
            position: fixed;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #666;
            border-radius: 10px;
        }

        .sidebar h2 {
            text-align: center;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 15px;
            text-decoration: none;

        }

        .sidebar a:hover {
            background: #495057;
        }

        .content {
            margin-left: 250px;
            padding: 20px;

        }

        .card {

            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .stats {

            display: flex;
            gap: 20px;
        }

        .stat {

            flex: 1;
            background: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>ADMIN</h2>
        <a href="../index.php">
            🏠 Về trang chủ
        </a>
        <a href="members/index.php">👥 Hội viên</a>

        <a href="events/index.php">📅 Sự kiện</a>

        <a href="news/index.php">📰 Tin tức</a>
        <a href="tourism/index.php">🌍 Điểm đến du lịch</a>

        <a href="foods/index.php">🍜 Ẩm thực</a>

        <a href="gallery/index.php">🖼 Thư viện ảnh</a>

        <a href="users.php">👤 Quản lý người dùng</a>

        <a href="member_requests.php">📋 Đơn hội viên</a>

        <a href="reports/index.php">📈 Báo cáo</a>

        <a href="../login/logout.php">🚪 Đăng xuất</a>
    </div>

    <div class="content">

        <h1>Dashboard</h1>

        <p>
            Xin chào:
            <b><?php echo $_SESSION['username']; ?></b>
        </p>

        <div class="stats">

            <div class="stat">
                <h2>
                    <?php echo $totalMembers; ?>
                </h2>
                <p>Hội viên</p>
            </div>

            <div class="stat">
                <h2>
                    <?php echo $totalEvents; ?>
                </h2>
                <p>Sự kiện</p>
            </div>

            <div class="stat">
                <h2>
                    <?php echo $totalNews; ?>
                </h2>

                <p>Tin tức</p>
            </div>

            <div class="stat">
                <h2>
                    <?php echo number_format($totalPayments['total']); ?>
                </h2>
                <p>Doanh thu</p>

            </div>

        </div>

        <div class="card">
            <h2>Giới thiệu hệ thống</h2>

            <p>
                Hệ thống quản lý Hiệp hội Du lịch hỗ trợ quản lý hội viên,
                sự kiện, tin tức, thanh toán và báo cáo thống kê.
            </p>
        </div>
    </div>
</body>

</html>