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

        /*================ SIDEBAR ================*/

        .sidebar {

            width: 270px;
            min-height: 100vh;

            position: fixed;
            left: 0;
            top: 0;

            background: #1f4ed8;
            color: #fff;

            overflow-y: auto;
        }

        .logo {

            font-size: 28px;
            font-weight: bold;

            text-align: center;

            padding: 28px 0;

            border-bottom: 1px solid rgba(255, 255, 255, .15);

        }

        .sidebar>a {

            display: block;

            padding: 18px 28px;

            color: #fff;

            text-decoration: none;

            font-size: 18px;

            font-weight: 600;

            transition: .25s;

        }

        .sidebar>a:hover {

            background: rgba(255, 255, 255, .12);

        }

        /*================ SUB MENU ================*/

        .sub-menu {

            display: none;

            background: rgba(255, 255, 255, .08);

        }

        .sub-item {

            display: block;

            padding: 15px 48px !important;

            color: #fff !important;

            text-decoration: none;

            font-size: 16px;

            font-weight: 500;

            background: none !important;

            border-radius: 0 !important;

            margin: 0 !important;

        }

        .sub-item:hover {

            background: rgba(255, 255, 255, .12) !important;

        }

        /*================ CONTENT ================*/

        .content {

            margin-left: 270px;

            width: calc(100% - 270px);

        }

        /*================ TAB ================*/

        #tab-bar {

            display: none;

            height: 46px;

            background: #1f4ed8;

            overflow-x: auto;

            white-space: nowrap;

        }

        .tab {

            display: inline-block;

            padding: 12px 22px;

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

        /*================ MAIN ================*/

        .main {

            padding: 32px;

        }

        .top-box {

            background: #fff;

            border-radius: 22px;

            padding: 28px;

            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);

            margin-bottom: 26px;

        }

        .search-group {

            display: flex;

            gap: 15px;

            align-items: center;

            flex-wrap: wrap;

        }

        .search-group input {

            width: 330px;

            padding: 14px 18px;

            border: 1px solid #ddd;

            border-radius: 12px;

            font-size: 15px;

        }

        /*================ BUTTON ================*/

        .btn {

            display: inline-block;

            padding: 14px 22px;

            border-radius: 12px;

            text-decoration: none;

            color: #fff;

            font-weight: 600;

            transition: .25s;

        }

        .btn:hover {

            opacity: .9;

        }

        .btn-search {

            background: #0d6efd;

            border: none;

            cursor: pointer;

        }

        .btn-add {

            background: #28a745;

        }

        .btn-back {

            background: #6c757d;

        }

        /*================ TABLE ================*/

        .table-box {

            background: #fff;

            border-radius: 22px;

            overflow: hidden;

            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);

        }

        table {

            width: 100%;

            border-collapse: collapse;

        }

        th {

            background: #0d6efd;

            color: #fff;

            padding: 18px;

            font-size: 17px;

            font-weight: 600;

        }

        td {

            padding: 18px;

            text-align: center;

            border-bottom: 1px solid #eee;

            vertical-align: middle;

        }

        td img {

            width: 130px;

            height: 85px;

            object-fit: cover;

            border-radius: 10px;

        }

        .btn-view {

            display: inline-block;

            padding: 10px 18px;

            background: #17a2b8;

            color: #fff;

            border-radius: 10px;

            text-decoration: none;

        }

        .status {

            display: inline-block;

            padding: 9px 20px;

            background: #28a745;

            color: #fff;

            border-radius: 30px;

            font-size: 14px;

        }

        /*================ IFRAME ================*/

        #page-frame {

            width: 100%;

            height: calc(100vh - 46px);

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
                onclick="openPage('manager/index.php?id=<?= $first_id ?>','🏢 Thông tin công ty')"
                class="sub-item">
                🏢 Thông tin công ty
            </a>

            <a href="javascript:void(0);"
                onclick="openPage('tours/index.php','🚌 Quản lý tour')"
                class="sub-item">
                🚌 Quản lý tour
            </a>

        </div>

        <!-- Thông tin sản phẩm -->
        <a href="javascript:void(0);" id="productBtn">
            🚌 Xem thông tin ▼
        </a>

        <div id="productMenu" style="display:none;">

            <a href="javascript:void(0);"
                onclick="openPage('manager/index.php?id=<?= $first_id ?>','🏢 Thông tin công ty')"
                class="sub-item">
                🏢 Thông tin công ty
            </a>

            <a href="javascript:void(0);"
                onclick="openPage('tours/list.php','🚌 Danh sách tour')"
                class="sub-item">
                🚌 Danh sách tour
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