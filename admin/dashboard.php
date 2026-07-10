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
            background: linear-gradient(180deg, #0d6efd, #0a58ca);
            color: #fff;
            position: fixed;
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: 3px 0 15px rgba(0, 0, 0, .15);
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
            padding: 22px;
            font-size: 24px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, .2);
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            color: #fff;
            padding: 14px 20px;
            text-decoration: none;
            transition: .25s;
            font-size: 15px;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, .18);
            padding-left: 28px;
        }

        .content {
            margin-left: 250px;
            padding: 0;
            width: calc(100% - 250px);
            min-height: 100vh;
        }


        .card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
            margin-top: 15px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin: 20px 0;
        }

        .stat {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .sub-item {

            display: block;
            padding: 13px 20px 13px 40px !important;
            background: #2c3136;
            color: white;
            text-decoration: none;
            transition: .3s;

        }

        .sub-item:hover {
            background: #495057;

        }

        #tab-bar {
            display: flex;
            align-items: center;
            height: 42px;
            background: #0d6efd;
            overflow-x: hidden;
            border-radius: 8px 8px 0 0;
        }

        .tab {

            padding: 10px 20px;
            color: white;
            cursor: pointer;
            border-right: 1px solid #555;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;

        }

        .tab.active {
            background: #fff;
            color: #0d6efd;
            font-weight: bold;
        }

        .tab .close {

            color: red;
            margin-left: 10px;
            cursor: pointer;

        }


        #main-content {
            width: 100%;
            min-height: 100vh;
            background: #f5f7fb;
            overflow: hidden;
        }

        #home-content {
            margin-top: 0;
            padding-top: 10px;
        }

        #main-content iframe {
            width: 100%;
            height: calc(100vh - 100px);
            border: none;
        }

        #iframe-content {
            width: 100%;
            height: calc(100vh - 42px);
        }

        #page-frame {
            width: 100%;
            height: calc(100vh - 42px);
            border: none;
            display: block;
        }

        .close {
            color: red;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>ADMIN</h2>

        <a href="javascript:void(0)" onclick="location.reload()">
            🏠 Dashboard
        </a>

        <a href="javascript:void(0);" id="memberBtn">
            👥 Hội viên ▼
        </a>

        <div id="memberMenu" style="display:none;background:#2c3136;">

            <a href="javascript:void(0)"
                onclick="openPage('members/hotels/index.php','🏨 Khách sạn')"
                class="sub-item">
                🏨 Khách sạn
            </a>

            <a href="javascript:void(0)"
                onclick="openPage('members/restaurants/index.php','🍽 Nhà hàng')"
                class="sub-item">
                🍽 Nhà hàng
            </a>

            <a href="javascript:void(0)"
                onclick="openPage('members/attractions/index.php','🎡 Khu vui chơi')"
                class="sub-item">
                🎡 Khu vui chơi
            </a>

            <a href="javascript:void(0)"
                onclick="openPage('members/travel_agencies/index.php','🚌 Lữ hành')"
                class="sub-item">
                🚌 Lữ hành
            </a>

        </div>

        <a href="javascript:void(0)"
            onclick="openPage('events/index.php','📅 Sự kiện')">
            📅 Sự kiện
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('news/index.php','📰 Tin tức')">
            📰 Tin tức
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('tourism/index.php','🌍 Điểm đến du lịch')">
            🌍 Điểm đến du lịch
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('foods/index.php','🍜 Ẩm thực')">
            🍜 Ẩm thực
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('gallery/index.php','🖼 Thư viện ảnh')">
            🖼 Thư viện ảnh
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('users.php','👤 Quản lý người dùng')">
            👤 Quản lý người dùng
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('member_requests.php','📋 Đơn hội viên')">
            📋 Đơn hội viên
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('reports/index.php','📈 Báo cáo')">
            📈 Báo cáo
        </a>

        <a href="../login/logout.php">
            🚪 Đăng xuất
        </a>
    </div>

    <div class="content">


        <div id="tab-bar">

            <div id="homeTab" style="display:none;"></div>

        </div>

        <div id="main-content">

            <div id="home-content">

                <h2>Xin chào: <?php echo $_SESSION['username']; ?></h2>

                <div class="stats">

                    <div class="stat">
                        <h2><?php echo $totalMembers; ?></h2>
                        <p>Hội viên</p>
                    </div>

                    <div class="stat">
                        <h2><?php echo $totalEvents; ?></h2>
                        <p>Sự kiện</p>
                    </div>

                    <div class="stat">
                        <h2><?php echo $totalNews; ?></h2>
                        <p>Tin tức</p>
                    </div>

                    <div class="stat">
                        <h2><?php echo number_format($totalPayments['total']); ?></h2>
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

            <iframe
                id="page-frame"
                style="display:none;width:100%;height:calc(100vh - 120px);border:none;">
            </iframe>

        </div>


    </div>

    </div>

    <script>
        const btn = document.getElementById("memberBtn");
        const menu = document.getElementById("memberMenu");

        btn.onclick = function() {
            menu.style.display =
                menu.style.display === "block" ?
                "none" :
                "block";
        };

        const openedTabs = {};

        function openPage(page, title) {

            let id = "tab_" + btoa(page);

            if (openedTabs[id]) {
                activateTab(id, page);
                return;
            }

            let tab = document.createElement("div");

            tab.className = "tab";

            tab.id = id;

            tab.innerHTML =
                title +
                '<span class="close">×</span>';

            document.getElementById("tab-bar").appendChild(tab);

            openedTabs[id] = page;

            tab.onclick = function(e) {

                if (e.target.classList.contains("close")) {

                    closeTab(id);

                    return;
                }

                activateTab(id, page);

            };

            activateTab(id, page);

        }

        function activateTab(id, page) {

            document.querySelectorAll(".tab").forEach(function(t) {

                t.classList.remove("active");

            });

            document.getElementById(id).classList.add("active");

            document.getElementById("home-content").style.display = "none";

            let frame = document.getElementById("page-frame");

            frame.style.display = "block";

            frame.src = page;

        }

        function closeTab(id) {

            delete openedTabs[id];

            document.getElementById(id).remove();

            let tabs = document.querySelectorAll("#tab-bar .tab");

            if (tabs.length == 1) {

                showHome();

                return;

            }

            let last = tabs[tabs.length - 1];

            let page = openedTabs[last.id];

            activateTab(last.id, page);

        }

        function showHome() {

            document.querySelectorAll(".tab").forEach(function(t) {

                t.classList.remove("active");

            });

            document.getElementById("homeTab").classList.add("active");

            document.getElementById("home-content").style.display = "block";

            let frame = document.getElementById("page-frame");

            frame.style.display = "none";

            frame.src = "";

        }

        document.getElementById("homeTab").onclick = showHome;
    </script>

</body>

</html>