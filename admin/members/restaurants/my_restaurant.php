    <?php
    session_start();
    require_once '../../../config/database.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../../login/login.php");
        exit();
    }

    $user_id = (int)$_SESSION['user_id'];

    $keyword = "";

    if (isset($_GET['keyword'])) {

        $keyword = mysqli_real_escape_string(
            $conn,
            $_GET['keyword']
        );

        $sql = "
    SELECT *
    FROM restaurants
    WHERE user_id='$user_id'
    AND(
    restaurant_name LIKE '%$keyword%'
    OR address LIKE '%$keyword%'
    OR cuisine_type LIKE '%$keyword%'
    )
    ";
    } else {

        $sql = "
    SELECT *
    FROM restaurants
    WHERE user_id='$user_id'
    ";
    }

    $result = mysqli_query($conn, $sql);


    $first = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT restaurant_id
    FROM restaurants
    WHERE user_id='$user_id'
    LIMIT 1"
        )
    );

    $first_id = $first['restaurant_id'] ?? 0;

    ?>

    <!DOCTYPE html>
    <html lang="vi">

    <head>
        <meta charset="UTF-8">
        <title>Nhà hàng của tôi</title>

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI';
            }

            body {
                display: flex;
                background: #eef2f7;
            }


            .logo {

                font-size: 30px;
                font-weight: bold;
                text-align: center;
                margin-bottom: 30px;

            }


            .main {

                flex: 1;
                padding: 30px;

            }

            .top-box {

                background: white;
                padding: 25px;
                border-radius: 20px;
                margin-bottom: 25px;
                box-shadow: 0 5px 20px rgba(0, 0, 0, .1);

            }

            .search-group {

                display: flex;
                gap: 15px;
                align-items: center;
                flex-wrap: wrap;

            }

            .search-group input {

                padding: 14px;
                width: 300px;
                border: 1px solid #ddd;
                border-radius: 10px;

            }

            .btn {

                padding: 14px 20px;
                border-radius: 10px;
                text-decoration: none;
                font-weight: bold;
                color: white;
                border: none;
                cursor: pointer;

            }

            .btn-search {
                background: #fd7e14;
            }

            .btn-add {
                background: #28a745;
            }

            .btn-edit {
                background: #ffc107;
                color: black;
            }

            .btn-delete {
                background: #dc3545;
            }

            .btn-refresh {
                background: #6c757d;
            }

            .table-box {

                background: white;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 5px 20px rgba(0, 0, 0, .1);

            }

            table {

                width: 100%;
                border-collapse: collapse;

            }

            th {

                background: #fd7e14;
                color: white;
                padding: 18px;

            }

            td {

                padding: 18px;
                text-align: center;
                border-bottom: 1px solid #eee;

            }

            img {

                width: 140px;
                height: 90px;
                object-fit: cover;
                border-radius: 10px;

            }

            .status {

                display: inline-block;
                padding: 10px 18px;
                background: #28a745;
                color: white;
                border-radius: 30px;
                font-size: 13px;

            }

            .btn-view {

                padding: 10px 15px;
                background: #0d6efd;
                color: white;
                text-decoration: none;
                border-radius: 10px;

            }

            .sidebar {
                width: 250px;
                height: 100vh;
                background: #fd7e14;
                position: fixed;
                overflow-y: auto;
            }

            .sidebar h2 {
                color: #fff;
                text-align: center;
                padding: 25px 0;
                margin: 0;
                font-size: 24px;
            }

            .sidebar a {
                display: block;
                padding: 15px 20px;
                color: #fff;
                text-decoration: none;
                transition: .3s;
                font-weight: 500;
                background: none;
                margin: 0;
                border-radius: 0;
            }

            .sidebar a:hover {
                background: #fb923c;
            }

            .sub-item {
                display: block;
                padding: 13px 20px 13px 45px !important;
                background: #fb923c !important;
                color: #fff !important;
            }

            .sub-item:hover {
                background: #fdba74 !important;
            }

            .content {
                flex: 1;
                margin-left: 250px;
            }

            #tab-bar {
                height: 42px;
                display: none;
                background: #ea580c;
                overflow-x: auto;
            }

            .tab {
                padding: 10px 20px;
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
        </style>

    </head>

    <body>

        <div class="sidebar">

            <h2>HỘI VIÊN</h2>

            <a href="javascript:void(0)" onclick="showHome()">
                🏠 Trang chủ
            </a>

            <!-- CẬP NHẬT THÔNG TIN -->

            <a href="javascript:void(0);" id="updateBtn">
                📝 Cập nhật thông tin ▼
            </a>

            <div id="updateMenu" style="display:none;">

                <a href="javascript:void(0)"
                    onclick="openPage('manager/index.php?id=<?= $first_id ?>','🍽 Thông tin nhà hàng')"
                    class="sub-item">
                    🍽 Thông tin nhà hàng
                </a>

                <a href="javascript:void(0)"
                    onclick="openPage('menu/index.php?id=<?= $first_id ?>','📖 Thực đơn')"
                    class="sub-item">
                    📖 Thực đơn
                </a>

            </div>

            <!-- THÔNG TIN SẢN PHẨM -->

            <a href="javascript:void(0);" id="productBtn">
                🍽 Thông tin sản phẩm ▼
            </a>

            <div id="productMenu" style="display:none;">

                <a href="javascript:void(0)"
                    onclick="openPage('view.php?id=<?= $first_id ?>','🍽 Thông tin nhà hàng')"
                    class="sub-item">
                    🍽 Thông tin nhà hàng
                </a>

                <a href="javascript:void(0)"
                    onclick="openPage('menu/list.php?id=<?= $first_id ?>','🖼 Hình ảnh thực đơn')"
                    class="sub-item">
                    🖼 Danh sách thực đơn
                </a>

            </div>

            <hr style="margin:18px 0;border:none;border-top:1px solid rgba(255,255,255,.2);">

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

            <div id="main-content">
                <div id="home-content">
                    <div class="main">
                        <div class="top-box">
                            <form method="GET">
                                <div class="search-group">

                                    <input
                                        type="text"
                                        name="keyword"
                                        placeholder="Tìm nhà hàng..."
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

                                    <button
                                        type="button"
                                        class="btn btn-edit"
                                        onclick="editRestaurant()">
                                        Sửa
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-delete"
                                        onclick="deleteRestaurant()">
                                        Xóa
                                    </button>

                                    <a
                                        href="my_restaurant.php"
                                        class="btn btn-refresh">
                                        Làm mới
                                    </a>
                                </div>
                            </form>
                        </div>

                        <div class="table-box">

                            <table>
                                <tr>

                                    <th width="40">
                                        <input type="checkbox" id="checkAll">
                                    </th>

                                    <th>ID</th>
                                    <th>Tên</th>
                                    <th>Ảnh</th>
                                    <th>Ẩm thực</th>
                                    <th>Sức chứa</th>
                                    <th>Trạng thái</th>
                                    <th>Xem</th>

                                </tr>

                                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                                    <tr>

                                        <td>
                                            <input
                                                type="checkbox"
                                                class="restaurant-check"
                                                value="<?= $row['restaurant_id'] ?>">
                                        </td>

                                        <td><?= $row['restaurant_id'] ?></td>

                                        <td>

                                            <a href="view.php?id=<?= $row['restaurant_id'] ?>">

                                                <?= htmlspecialchars($row['restaurant_name']) ?>
                                            </a>

                                        </td>

                                        <td>
                                            <?php

                                            if (!empty($row['image'])) {

                                                $image = "../../../" . $row['image'];
                                            } else {

                                                $image = "../../../assets/images/restaurants/default.jpg";
                                            }
                                            ?>
                                            <img src="<?= $image ?>">
                                        </td>

                                        <td><?= htmlspecialchars($row['cuisine_type']) ?></td>

                                        <td><?= $row['capacity'] ?></td>

                                        <td>
                                            <span class="status">
                                                <?= $row['status'] ?>
                                            </span>
                                        </td>

                                        <td>

                                            <a
                                                class="btn-view"
                                                href="view.php?id=<?= $row['restaurant_id'] ?>">
                                                Xem chi tiết
                                            </a>
                                        </td>

                                    </tr>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <iframe
                id="page-frame"
                style="
                display:none;
                width:100%;
                height:calc(100vh - 42px);
                border:none;
                background:#fff;
                border-radius:12px;">
            </iframe>

        </div>
        <?php include '../../../uploads/translate.php'; ?>
        <script>
            const updateBtn = document.getElementById("updateBtn");

            const updateMenu = document.getElementById("updateMenu");

            updateBtn.onclick = function() {

                updateMenu.style.display =
                    updateMenu.style.display == "block" ?
                    "none" : "block";
            };

            const productBtn = document.getElementById("productBtn");

            const productMenu = document.getElementById("productMenu");

            productBtn.onclick = function() {

                productMenu.style.display =
                    productMenu.style.display == "block" ?
                    "none" : "block";
            };
        </script>
        <script>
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
                activateTab(last.id, openedTabs[last.id]);
            }

            function showHome() {
                document.querySelectorAll(".tab").forEach(function(tab) {
                    tab.classList.remove("active");
                });

                document.getElementById("homeTab").classList.add("active");
                document.getElementById("home-content").style.display = "block";
                let frame = document.getElementById("page-frame");
                frame.src = "";
                frame.style.display = "none";

            }
            document.getElementById("homeTab").onclick = showHome;
        </script>
    </body>
    </html>