<?php
session_start();
require_once '../../../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    (
        $_SESSION['role'] != 'admin' &&
        $_SESSION['role'] != 'member'
    )
) {
    header("Location:index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$action = $_GET['action'] ?? "list";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$keyword = "";

if (isset($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    AND(
        attraction_name LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
        OR attraction_type LIKE '%$keyword%'
    )";
} else {

    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    ";
}

$result = mysqli_query($conn, $sql);

$first = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT attraction_id
        FROM attractions
        WHERE user_id='$user_id'
        LIMIT 1"
    )
);

$first_id = $first['attraction_id'] ?? 0;

?>

<div class="sidebar">

    <h2>HỘI VIÊN</h2>

    <a href="javascript:void(0)" onclick="showHome()">
        🏠 Trang chủ
    </a>

    <a href="javascript:void(0);" id="updateBtn">
        📝 Cập nhật thông tin ▼
    </a>

    <div id="updateMenu" style="display:none;">

        <a href="javascript:void(0)"
            onclick="openPage('edit.php?id=<?= $first_id ?>','🎡 Thông tin khu vui chơi')"
            class="sub-item">
            🎡 Thông tin khu vui chơi
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('edit_ticket.php?id=<?= $first_id ?>','🎫 Giá vé')"
            class="sub-item">
            🎫 Giá vé
        </a>

    </div>

    <a href="javascript:void(0);" id="productBtn">
        🎡 Thông tin sản phẩm ▼
    </a>

    <div id="productMenu" style="display:none;">

        <a href="javascript:void(0)"
            onclick="openPage('view.php?id=<?= $first_id ?>','🎡 Thông tin khu vui chơi')"
            class="sub-item">
            🎡 Thông tin khu vui chơi
        </a>

        <a href="javascript:void(0)"
            onclick="openPage('gallery.php?id=<?= $first_id ?>','🖼️ Ảnh khu vui chơi')"
            class="sub-item">
            🖼️ Ảnh khu vui chơi
        </a>

    </div>

    <hr style="margin:18px 0;border:none;border-top:1px solid rgba(255,255,255,.2);">

    <a href="/tourism_association/login/logout.php">
        🚪 Đăng xuất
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
                <style>
                    .top-box {
                        background: #fff;
                        padding: 25px;
                        border-radius: 20px;
                        margin-bottom: 25px;
                        box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
                    }

                    .search-group {
                        display: flex;
                        gap: 15px;
                        align-items: center;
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
                        color: white;
                        font-weight: bold;
                    }

                    .btn-search {
                        background: #17a2b8;
                        border: none;
                    }

                    .btn-add {
                        background: #28a745;
                    }

                    .btn-back {
                        background: #6c757d;
                    }

                    .table-box {
                        background: #fff;
                        border-radius: 20px;
                        overflow: hidden;
                        box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }

                    th {
                        background: #17a2b8;
                        color: #fff;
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

                    .btn-view {
                        padding: 10px 15px;
                        background: #0d6efd;
                        border-radius: 10px;
                        text-decoration: none;
                        color: #fff;
                    }

                    .sidebar {
                        width: 250px;
                        height: 100vh;
                        background: #17a2b8;
                        position: fixed;
                        overflow-y: auto;
                    }

                    .sidebar h2 {
                        color: #fff;
                        text-align: center;
                        padding: 25px 0;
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
                        background: #0f8fa5;
                    }

                    .sub-item {
                        display: block;
                        padding: 13px 20px 13px 45px !important;
                        background: #0f8fa5;
                        color: #fff;
                    }

                    .sub-item:hover {
                        background: #11a8c2;
                    }

                    .content {
                        flex: 1;
                        margin-left: 250px;
                    }

                    #tab-bar {
                        height: 42px;
                        display: none;
                        background: #0f8fa5;
                        overflow-x: auto;
                    }

                    .tab {
                        display: inline-block;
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

                <div class="top-box">
                    <form method="GET">
                        <div class="search-group">
                            <input
                                type="text"
                                name="keyword"
                                placeholder="Tìm khu vui chơi..."
                                value="<?= htmlspecialchars($keyword) ?>">

                            <button
                                class="btn btn-search"
                                type="submit">
                                Tìm kiếm
                            </button>

                            <a href="my_attraction.php?action=add" class="btn btn-add">
                                + Thêm
                            </a>

                            <a
                                href="#"
                                id="btnEdit"
                                class="btn"
                                style="background:#ffc107;color:black;">
                                Sửa
                            </a>

                            <a
                                href="#"
                                id="btnDelete"
                                class="btn"
                                style="background:#dc3545;">
                                Xóa
                            </a>

                            <a
                                href="my_attraction.php"
                                class="btn btn-back">
                                Làm mới
                            </a>
                        </div>
                    </form>
                </div>

                <?php if ($action == "list") { ?>
                    <div class="table-box">
                        <table>
                            <tr>
                                <th width="40">
                                    <input type="checkbox" id="checkAll">
                                </th>
                                <th>ID</th>
                                <th>Tên</th>
                                <th>Ảnh</th>
                                <th>Địa chỉ</th>
                                <th>Giá</th>
                                <th>Xem</th>

                            </tr>

                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>

                                    <td>
                                        <input
                                            type="checkbox"
                                            class="attraction-check"
                                            value="<?= $row['attraction_id'] ?>">
                                    </td>

                                    <td>
                                        <?= $row['attraction_id'] ?>
                                    </td>

                                    <td>
                                        <a href="my_attraction.php?action=view&id=<?= $row['attraction_id'] ?>">
                                            <?= htmlspecialchars($row['attraction_name']) ?>
                                        </a>
                                    </td>

                                    <td>
                                        <?php
                                        if (!empty($row['image'])) {

                                            $image = "../../../uploads/attractions/" . $row['image'];

                                            if (!file_exists($image)) {

                                                $image = "../../../" . $row['image'];
                                            }
                                        } else {

                                            $image = "../../../assets/images/attractions/default.jpg";
                                        }
                                        ?>
                                        <img src="<?= $image ?>">
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['address']) ?>
                                    </td>

                                    <td>
                                        <?= number_format($row['adult_ticket']) ?> VNĐ
                                    </td>

                                    <td>

                                        <a
                                            class="btn-view"
                                            href="my_attraction.php?action=view&id=<?= $row['attraction_id'] ?>">
                                            Xem chi tiết
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                <?php } ?>

                <?php
                if ($action == "add") {

                    include "add.php";
                } elseif ($action == "edit") {

                    include "edit.php";
                } elseif ($action == "update") {

                    include "update.php";
                } elseif ($action == "view") {

                    include "view.php";
                }

                ?>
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

                <script>
                    document.getElementById("updateBtn").onclick = function() {

                        let menu = document.getElementById("updateMenu");

                        menu.style.display =
                            menu.style.display == "block" ?
                            "none" : "block";

                    };

                    document.getElementById("productBtn").onclick = function() {

                        let menu = document.getElementById("productMenu");

                        menu.style.display =
                            menu.style.display == "block" ?
                            "none" : "block";

                    };

                    function getSelectedAttractions() {

                        let ids = [];

                        document.querySelectorAll(".attraction-check:checked").forEach(function(item) {

                            ids.push(item.value);

                        });

                        return ids;

                    }

                    document.getElementById("checkAll").onchange = function() {

                        document.querySelectorAll(".attraction-check").forEach(item => {

                            item.checked = this.checked;

                        });

                    };

                    document.getElementById("btnEdit").onclick = function() {

                        let ids = getSelectedAttractions();

                        if (ids.length == 0) {

                            alert("Vui lòng chọn khu vui chơi.");

                            return;

                        }

                        if (ids.length > 1) {

                            alert("Chỉ được sửa một khu vui chơi.");

                            return;

                        }

                        location.href = "my_attraction.php?action=edit&id=" + ids[0];

                    };

                    document.getElementById("btnDelete").onclick = function() {

                        let ids = getSelectedAttractions();

                        if (ids.length == 0) {

                            alert("Vui lòng chọn khu vui chơi.");

                            return;

                        }

                        if (!confirm("Bạn chắc chắn muốn xóa?")) {

                            return;

                        }

                        location.href = "delete.php?ids=" + ids.join(",");

                    };
                </script>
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

        <?php include "../../layouts/footer.php"; ?>