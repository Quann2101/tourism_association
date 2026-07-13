<?php
session_start();
require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../login/login.php");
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
FROM hotels
WHERE user_id='$user_id'
AND(
hotel_name LIKE '%$keyword%'
OR address LIKE '%$keyword%'
)
";
} else {

    $sql = "
SELECT *
FROM hotels
WHERE user_id='$user_id'
";
}

$result = mysqli_query($conn, $sql);

$first = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT hotel_id
FROM hotels
WHERE user_id='$user_id'
LIMIT 1"
    )
);

$first_id = $first['hotel_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Khách sạn của tôi</title>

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

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #1d4ed8;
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
        }

        .sidebar a:hover {
            background: #2563eb;
        }

        .main {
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
            background: #0d6efd;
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
            background: #0d6efd;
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
            background: #17a2b8;
            border-radius: 10px;
            text-decoration: none;
            color: white;
        }

        .sub-item {
            display: block;
            padding: 13px 20px 13px 45px !important;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            transition: .3s;
        }

        .sub-item:hover {
            background: #3b82f6;
        }

        .content {
            flex: 1;
            margin-left: 250px;
        }

        #tab-bar {
            height: 42px;
            display: none;
            background: #1e40af;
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

        #page-frame {
            width: 100%;
            height: calc(100vh - 42px);
            border: none;
        }
    </style>

</head>

<body>
    <div class="sidebar">
        <h2>HỘI VIÊN</h2>

        <a href="javascript:void(0)" onclick="showHome()">
            🏠 Trang chủ
        </a>

        <!-- ================= CẬP NHẬT THÔNG TIN ================= -->

        <a href="javascript:void(0);" id="updateBtn">
            📝 Cập nhật thông tin ▼
        </a>

        <div id="updateMenu" style="display:none;">

            <a href="javascript:void(0)"
                onclick="openPage('edit.php?id=<?= $first_id ?>','🏨 Cập nhật thông tin khách sạn')"
                class="sub-item">
                🏨 Thông tin khách sạn
            </a>

            <a href="javascript:void(0)"
                onclick="openPage('rooms/index.php','🛏️ Cập nhật thông tin phòng')"
                class="sub-item">
                🛏️ Quản lý phòng
            </a>

        </div>

        <!-- ================= THÔNG TIN SẢN PHẨM ================= -->

        <a href="javascript:void(0);" id="productBtn">
            🏨 Thông tin sản phẩm ▼
        </a>

        <div id="productMenu" style="display:none;">

            <a href="javascript:void(0)"
                onclick="openPage('view.php?id=<?= $first_id ?>','🏨 Thông tin khách sạn')"
                class="sub-item">
                🏨 Thông tin khách sạn
            </a>

            <a href="javascript:void(0)"
                onclick="openPage('rooms/list.php','🛏️ Danh sách phòng')"
                class="sub-item">
                🛏️ Danh sách phòng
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

            <!-- Trang chủ -->
            <div id="home-content">

                <div class="main">

                    <div class="top-box">
                        <form method="GET">
                            <div class="search-group">

                                <input
                                    type="text"
                                    name="keyword"
                                    placeholder="Tìm khách sạn..."
                                    value="<?= htmlspecialchars($keyword) ?>">

                                <button class="btn btn-search" type="submit">
                                    Tìm kiếm
                                </button>

                                <a href="add.php" class="btn btn-add">
                                    + Thêm
                                </a>

                                <button
                                    type="button"
                                    class="btn btn-edit"
                                    onclick="editHotel()">
                                    Sửa
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-delete"
                                    onclick="deleteHotel()">
                                    Xóa
                                </button>

                                <a
                                    href="my_hotel.php"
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
                                <th>Số sao</th>
                                <th>Số phòng</th>
                                <th>Giá thấp</th>
                                <th>Giá cao</th>
                                <th>Trạng thái</th>
                                <th>Xem</th>
                            </tr>

                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td>
                                        <input
                                            type="checkbox"
                                            class="hotel-check"
                                            value="<?= $row['hotel_id'] ?>">
                                    </td>
                                    <td>
                                        <?= $row['hotel_id'] ?>
                                    </td>

                                    <td>
                                        <a href="view.php?id=<?= $row['hotel_id'] ?>">
                                            <?= htmlspecialchars($row['hotel_name']) ?>
                                        </a>
                                    </td>

                                    <td>
                                        <?php
                                        if (!empty($row['image'])) {
                                            $image = "../../../" . $row['image'];
                                        } else {
                                            $image = "../../../assets/images/hotels/default.jpg";
                                        }
                                        ?>

                                        <img src="<?= $image ?>" alt="Ảnh khách sạn">
                                    </td>

                                    <td>
                                        ⭐ <?= $row['star_rating'] ?>
                                    </td>

                                    <td>
                                        <?= $row['total_rooms'] ?>
                                    </td>

                                    <td>
                                        <?= number_format($row['min_price']) ?> VNĐ
                                    </td>

                                    <td>
                                        <?= number_format($row['max_price']) ?> VNĐ
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a class="btn-view" href="view.php?id=<?= $row['hotel_id'] ?>">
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

        <!-- iframe mở các trang con -->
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

        <?php include '../../../uploads/translate.php'; ?>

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

                tab.innerHTML =
                    title +
                    '<span class="close"> ×</span>';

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

                document.querySelectorAll(".tab").forEach(tab => {
                    tab.classList.remove("active");
                });

                document.getElementById(id).classList.add("active");
                document.getElementById("home-content").style.display = "none";
                const frame = document.getElementById("page-frame");
                frame.src = page;
                frame.style.display = "block";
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
                document.querySelectorAll(".tab").forEach(tab => {
                    tab.classList.remove("active");
                });
                document.getElementById("homeTab").classList.add("active");
                document.getElementById("home-content").style.display = "block";
                const frame = document.getElementById("page-frame");
                frame.src = "";
                frame.style.display = "none";
            }

            document.getElementById("homeTab").onclick = showHome;
        </script>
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

            function getSelectedHotels() {

                let ids = [];

                document.querySelectorAll(".hotel-check:checked")
                    .forEach(function(item) {

                        ids.push(item.value);

                    });

                return ids;
            }

            function editHotel() {

                let ids = getSelectedHotels();

                if (ids.length == 0) {

                    alert("Vui lòng chọn khách sạn.");

                    return;

                }

                if (ids.length > 1) {

                    alert("Chỉ được sửa một khách sạn.");

                    return;

                }
                location.href = "edit.php?id=" + ids[0];
            }

            function deleteHotel() {

                let ids = getSelectedHotels();

                if (ids.length == 0) {

                    alert("Vui lòng chọn khách sạn.");

                    return;

                }

                if (!confirm("Bạn chắc chắn muốn xóa?")) {

                    return;

                }
                location.href = "delete.php?ids=" + ids.join(",");
            }

            document.getElementById("checkAll").onchange = function() {
                document.querySelectorAll(".hotel-check").forEach(item => {
                    item.checked = this.checked;
                });

            };
        </script>
</body>

</html>