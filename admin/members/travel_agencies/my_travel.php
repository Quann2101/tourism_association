<?php
session_start();
require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$keyword = "";

if (isset($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql = "
    SELECT *
    FROM travel_agencies
    WHERE user_id='$user_id'
    AND(
        agency_name LIKE '%$keyword%'
        OR business_type LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
    )";
} else {

    $sql = "
    SELECT *
    FROM travel_agencies
    WHERE user_id='$user_id'
    ";
}

$result = mysqli_query($conn, $sql);

$first = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT agency_id
FROM travel_agencies
WHERE user_id='$user_id'
LIMIT 1"
    )
);

$first_id = $first['agency_id'] ?? 0;

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Công ty lữ hành của tôi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            display: flex;
            background: #eef2f7;
        }

        .sidebar {
            width: 240px;
            background: #6f42c1;
            padding: 25px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
        }

        .logo {
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 16px;
            margin-bottom: 12px;
            background: #fff;
            border-radius: 18px;
            text-decoration: none;
            color: #333;
            text-align: center;
            font-weight: 600;
            transition: .25s;
        }

        .sidebar a:hover {
            background: #6f42c1;
            color: #fff;
        }

        .sub-item {
            display: block;
            padding: 14px 20px 14px 45px !important;
            background: #b8cbe8 !important;
            font-size: 15px;
        }

        .sub-item:hover {
            background: #6f42c1 !important;
            color: #fff;
        }

        .content {
            flex: 1;
            margin-left: 240px;
            width: calc(100% - 240px);
        }

        #tab-bar {
            display: none;
            height: 42px;
            background: #6f42c1;
            overflow-x: auto;
            white-space: nowrap;
        }

        .tab {
            display: inline-block;
            padding: 10px 18px;
            color: #fff;
            cursor: pointer;
            border-right: 1px solid rgba(255, 255, 255, .2);
        }

        .tab.active {
            background: #fff;
            color: #000;
        }

        .close {
            color: red;
            margin-left: 8px;
            cursor: pointer;
        }

        .main {
            padding: 28px;
        }

        .top-box {
            background: #fff;
            padding: 24px;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
            margin-bottom: 24px;
        }

        .search-group {
            display: flex;
            gap: 14px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-group input {
            width: 280px;
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .btn {
            padding: 13px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            color: #fff;
            transition: .25s;
        }

        .btn:hover {
            opacity: .9;
        }

        .btn-search {
            background: #6f42c1;
            border: none;
            cursor: pointer;
        }

        .btn-add {
            background: #28a745;
        }

        .btn-back {
            background: #6c757d;
        }

        .table-box {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #6f42c1;
            color: #fff;
            padding: 18px;
            font-weight: 600;
        }

        td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        td img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            background: #fff;
        }

        .btn-view {
            display: inline-block;
            padding: 10px 16px;
            background: #0d6efd;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
        }

        .status {
            display: inline-block;
            padding: 8px 18px;
            background: #28a745;
            color: #fff;
            border-radius: 30px;
            font-size: 14px;
        }

        #page-frame {
            width: 100%;
            height: calc(100vh - 42px);
            border: none;
            display: none;
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="logo">
            Hội viên
        </div>

        <a href="../index.php">
            🏠 Trang chủ
        </a>

        <!-- Cập nhật thông tin -->
        <a href="javascript:void(0);" id="updateBtn">
            📝 Cập nhật thông tin ▼
        </a>

        <div id="updateMenu" style="display:none;">

            <a href="javascript:void(0);"
                onclick="openPage('edit.php?id=<?= $first_id ?>','🏢 Thông tin công ty')"
                class="sub-item">

                🏢 Thông tin công ty

            </a>

            <a href="javascript:void(0);"
                onclick="openPage('edit_tour.php?id=<?= $first_id ?>','🚌 Thông tin tour')"
                class="sub-item">

                🚌 Thông tin tour

            </a>

        </div>

        <!-- Thông tin sản phẩm -->
        <!-- Thông tin sản phẩm -->
        <a href="javascript:void(0);" id="productBtn">
            🚌 Thông tin sản phẩm ▼
        </a>

        <div id="productMenu" style="display:none;">

            <a href="javascript:void(0);"
                onclick="openPage('view.php?id=<?= $first_id ?>','🏢 Thông tin lữ hành')"
                class="sub-item">

                🏢 Thông tin lữ hành

            </a>

            <a href="javascript:void(0);"
                onclick="openPage('view_tour.php?id=<?= $first_id ?>','🚌 Thông tin tour')"
                class="sub-item">

                🚌 Thông tin tour

            </a>

        </div>

        <a href="/tourism_association/login/logout.php">
            🚪 Đăng xuất
        </a>

    </div>
    <div class="content">

        <div id="tab-bar">
            <div class="tab active" id="homeTab">
                Trang chủ
            </div>
        </div>

        <div id="home-content"></div>


        <div class="main">

            <div class="top-box">

                <form method="GET">

                    <div class="search-group">

                        <input
                            type="text"
                            name="keyword"
                            placeholder="Tìm công ty..."
                            value="<?= htmlspecialchars($keyword) ?>">

                        <button
                            class="btn btn-search"
                            type="submit">

                            Tìm kiếm

                        </button>

                        <a
                            href="add.php"
                            class="btn btn-add">

                            + Thêm

                        </a>

                        <a
                            href="edit.php?id=<?= $first_id ?>"
                            class="btn"
                            style="background:#ffc107;color:black;">

                            Sửa

                        </a>

                        <a
                            href="delete.php?id=<?= $first_id ?>"
                            class="btn"
                            style="background:#dc3545;"
                            onclick="return confirm('Bạn chắc chắn muốn xóa?')">

                            Xóa

                        </a>

                        <a
                            href="my_travel.php"
                            class="btn btn-back">

                            Làm mới

                        </a>

                    </div>

                </form>

            </div>


            <div class="table-box">

                <table>

                    <tr>

                        <th>ID</th>
                        <th>Tên</th>
                        <th>Logo</th>
                        <th>Đại diện</th>
                        <th>Loại hình</th>
                        <th>Trạng thái</th>
                        <th>Xem</th>

                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>
                                <?= $row['agency_id'] ?>
                            </td>

                            <td>

                                <a href="view.php?id=<?= $row['agency_id'] ?>">

                                    <?= htmlspecialchars($row['agency_name']) ?>

                                </a>

                            </td>

                            <td>

                                <?php

                                if (!empty($row['image'])) {

                                    $image = "../../../" . $row['image'];
                                } else {

                                    $image = "../../../assets/images/travel_agencies/default.png";
                                }

                                ?>

                                <img src="<?= $image ?>">

                            </td>

                            <td>

                                <?= htmlspecialchars($row['representative']) ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($row['business_type']) ?>

                            </td>

                            <td>

                                <span class="status">

                                    <?= htmlspecialchars($row['status']) ?>

                                </span>

                            </td>

                            <td>

                                <a
                                    class="btn-view"
                                    href="view.php?id=<?= $row['agency_id'] ?>">

                                    Xem chi tiết

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                </table>

            </div>

        </div>


        <iframe
            id="page-frame"
            style="display:none;width:100%;height:calc(100vh - 42px);border:none;">
        </iframe>

    </div>

    <?php include '../../../uploads/translate.php'; ?>
    <script>
        document.getElementById("updateBtn").onclick = function() {
            let menu = document.getElementById("updateMenu");
            menu.style.display =
                (menu.style.display == "block") ? "none" : "block";
        };

        document.getElementById("productBtn").onclick = function() {
            let menu = document.getElementById("productMenu");
            menu.style.display =
                (menu.style.display == "block") ? "none" : "block";
        };
    </script>
    <script>
        // Mở / đóng menu
        document.getElementById("updateBtn").onclick = function() {
            let menu = document.getElementById("updateMenu");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        };

        document.getElementById("productBtn").onclick = function() {
            let menu = document.getElementById("productMenu");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        };

        let openedTabs = {};

        function openPage(page, title) {

            document.getElementById("tab-bar").style.display = "flex";

            let id = "tab_" + btoa(page);

            if (openedTabs[id]) {
                activateTab(id, page);
                return;
            }

            let tab = document.createElement("div");

            tab.className = "tab";
            tab.id = id;
            tab.innerHTML = title + '<span class="close"> ×</span>';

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

            document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
            document.getElementById(id).classList.add("active");

            // Ẩn trang chủ
            document.querySelector(".main").style.display = "none";

            let frame = document.getElementById("page-frame");
            frame.style.display = "block";
            frame.src = page;
        }

        function closeTab(id) {

            delete openedTabs[id];

            document.getElementById(id).remove();

            let tabs = document.querySelectorAll("#tab-bar .tab");

            if (tabs.length === 1) {
                showHome();
                return;
            }

            let last = tabs[tabs.length - 1];

            activateTab(last.id, openedTabs[last.id]);
        }

        function showHome() {

            document.getElementById("tab-bar").style.display = "none";

            document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
            document.getElementById("homeTab").classList.add("active");

            // Hiện lại trang chủ
            document.querySelector(".main").style.display = "block";

            let frame = document.getElementById("page-frame");
            frame.style.display = "none";
            frame.src = "";
        }

        document.getElementById("homeTab").onclick = showHome;
    </script>
</body>

</html>