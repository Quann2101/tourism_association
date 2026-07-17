<?php
session_start();
require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$keyword = "";

if (isset($_GET['keyword']) && trim($_GET['keyword']) != "") {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    AND(
        attraction_name LIKE '%$keyword%'
        OR attraction_type LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
    )
    ORDER BY attraction_id DESC
    ";
} else {
    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    ORDER BY attraction_id DESC
    ";
}

$result = mysqli_query($conn, $sql);

$first = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT attraction_id
FROM attractions
WHERE user_id='$user_id'
LIMIT 1
"));

$first_id = $first['attraction_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Khu vui chơi của tôi</title>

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

        /*==================== SIDEBAR ====================*/

        .sidebar {
            width: 270px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0d6efd;
            color: #fff;
            overflow-y: auto;
        }

        .logo {
            padding: 28px 0;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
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
        }

        .sub-item:hover {
            background: rgba(255, 255, 255, .12);
        }

        /*==================== CONTENT ====================*/

        .content {
            margin-left: 270px;
            width: calc(100% - 270px);
        }

        /*==================== TAB ====================*/

        #tab-bar {
            display: none;
            height: 46px;
            background: #0d6efd;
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
            margin-left: 8px;
            color: red;
            cursor: pointer;
        }

        /*==================== MAIN ====================*/

        .main {
            padding: 30px;
        }

        .top-box {
            background: #fff;
            padding: 25px;
            border-radius: 22px;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        .search-group {
            display: flex;
            gap: 14px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-group input {
            width: 330px;
            padding: 14px 18px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
        }

        .search-group input:focus {
            border-color: #0d6efd;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            color: #fff;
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

        .btn-edit {
            background: #ffc107;
            color: #000;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-refresh {
            background: #6c757d;
        }

        /*==================== TABLE ====================*/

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
            font-size: 16px;
        }

        td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        td img {
            width: 140px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }

        .name {
            font-size: 18px;
            font-weight: 700;
            color: #222;
            margin-bottom: 6px;
        }

        .address {
            font-size: 14px;
            color: #777;
        }

        .status {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 30px;
            background: #28a745;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-view {
            display: inline-block;
            padding: 10px 18px;
            background: #17a2b8;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-view:hover {
            background: #138496;
        }

        #page-frame {
            width: 100%;
            height: calc(100vh - 46px);
            border: none;
            display: none;
        }
    </style>

<body>
    <div class="sidebar">

        <div class="logo">
            Hội viên
        </div>

        <a href="../index.php">
            🏠 Trang chủ
        </a>

        <a href="javascript:void(0)" id="updateBtn">
            📝 Cập nhật thông tin ▼
        </a>

        <div id="updateMenu" class="sub-menu">

            <a
                href="javascript:void(0)"
                onclick="openPage('manager/index.php?id=<?= $first_id ?>','🏞 Thông tin khu vui chơi')"
                class="sub-item">
                🏞 Thông tin khu vui chơi
            </a>

            <a
                href="javascript:void(0)"
                onclick="openPage('tickets/index.php?attraction_id=<?= $first_id ?>','🎫 Quản lý giá vé')"
                class="sub-item">
                🎫 Quản lý giá vé
            </a>

        </div>

        <a href="javascript:void(0)" id="productBtn">
            🎡 Xem thông tin ▼
        </a>

        <div id="productMenu" class="sub-menu">

            <a
                href="javascript:void(0)"
                onclick="openPage('view.php?id=<?= $first_id ?>','🏞 Thông tin khu vui chơi')"
                class="sub-item">
                🏞 Thông tin khu vui chơi
            </a>

            <a
                href="javascript:void(0)"
                onclick="openPage('tickets/list.php','🎫 Danh sách giá vé')"
                class="sub-item">
                🎫 Danh sách giá vé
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

        <div class="main">

            <div class="top-box">

                <form method="GET">

                    <div class="search-group">

                        <input
                            type="text"
                            name="keyword"
                            placeholder="Tìm khu vui chơi..."
                            value="<?= htmlspecialchars($keyword) ?>">

                        <button
                            type="submit"
                            class="btn btn-search">
                            🔍 Tìm kiếm
                        </button>

                        <a
                            href="add.php"
                            class="btn btn-add">
                            ➕ Thêm
                        </a>

                        <a
                            href="javascript:void(0)"
                            class="btn btn-edit"
                            onclick="editSelected()">

                            📝 Sửa

                        </a>

                        <a
                            href="javascript:void(0)"
                            class="btn btn-delete"
                            onclick="deleteSelected()">

                            🗑 Xóa

                        </a>

                        <a
                            href="my_attraction.php"
                            class="btn btn-refresh">
                            ↻ Làm mới
                        </a>

                    </div>

                </form>

            </div>

            <div class="table-box">

                <table>
                    <tr>

                        <th width="50">
                            <input
                                type="checkbox"
                                id="checkAll">
                        </th>

                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên khu vui chơi</th>
                        <th>Loại hình</th>
                        <th>Sức chứa</th>
                        <th>Trạng thái</th>
                        <th>Xem</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <?php

                        if (!empty($row['image'])) {
                            $image = "../../../" . $row['image'];
                        } else {
                            $image = "../../../assets/images/attractions/default.jpg";
                        }

                        ?>
                        <tr>
                            <td>

                                <input
                                    type="checkbox"
                                    class="checkItem"
                                    value="<?= $row['attraction_id'] ?>">

                            </td>

                            <td>

                                <?= $row['attraction_id'] ?>

                            </td>

                            <td>
                                <img src="<?= $image ?>">
                            </td>

                            <td align="left">

                                <div class="name">
                                    <?= htmlspecialchars($row['attraction_name']) ?>
                                </div>

                                <div class="address">
                                    <?= htmlspecialchars($row['address']) ?>
                                </div>

                            </td>

                            <td>
                                <?= htmlspecialchars($row['attraction_type']) ?>
                            </td>

                            <td>
                                <?= number_format($row['capacity']) ?>
                            </td>

                            <td>

                                <span class="status">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>

                            </td>

                            <td>

                                <a
                                    class="btn-view"
                                    href="view.php?id=<?= $row['attraction_id'] ?>">
                                    👁 Xem chi tiết
                                </a>

                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

        <iframe
            id="page-frame"
            style="display:none;width:100%;height:calc(100vh - 46px);border:none;">
        </iframe>

    </div>

    <?php include '../../../uploads/translate.php'; ?>
    <script>
        document.getElementById("updateBtn").onclick = function() {

            let menu = document.getElementById("updateMenu");

            menu.style.display = (menu.style.display === "block") ? "none" : "block";

        };

        document.getElementById("productBtn").onclick = function() {

            let menu = document.getElementById("productMenu");

            menu.style.display = (menu.style.display === "block") ? "none" : "block";

        };

        /*================ CHỌN TẤT CẢ =================*/

        let checkAll = document.getElementById("checkAll");

        if (checkAll) {

            checkAll.onclick = function() {

                document.querySelectorAll(".checkItem").forEach(function(item) {

                    item.checked = checkAll.checked;

                });

            };

        }

        /*================ LẤY DANH SÁCH ĐÃ CHỌN =================*/

        function getSelectedIds() {

            let ids = [];

            document.querySelectorAll(".checkItem:checked").forEach(function(item) {

                ids.push(item.value);

            });

            return ids;

        }

        /*================ SỬA =================*/

        function editSelected() {

            let ids = getSelectedIds();

            if (ids.length == 0) {

                alert("Vui lòng chọn khu vui chơi cần sửa.");

                return;

            }

            if (ids.length > 1) {

                alert("Chỉ được chọn một khu vui chơi để sửa.");

                return;

            }

            location.href = "edit.php?id=" + ids[0];

        }

        /*================ XÓA =================*/

        function deleteSelected() {

            let ids = getSelectedIds();

            if (ids.length == 0) {

                alert("Vui lòng chọn khu vui chơi cần xóa.");

                return;

            }

            if (!confirm("Bạn chắc chắn muốn xóa " + ids.length + " khu vui chơi?")) {

                return;

            }

            location.href = "delete.php?ids=" + ids.join(",");

        }

        /*================ TAB =================*/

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

            document.querySelectorAll(".tab").forEach(function(tab) {

                tab.classList.remove("active");

            });

            document.getElementById(id).classList.add("active");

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

            document.querySelectorAll(".tab").forEach(function(tab) {

                tab.classList.remove("active");

            });

            document.getElementById("homeTab").classList.add("active");

            document.querySelector(".main").style.display = "block";

            let frame = document.getElementById("page-frame");

            frame.style.display = "none";

            frame.src = "";

        }

        document.getElementById("homeTab").onclick = showHome;
    </script>
</body>

</html>