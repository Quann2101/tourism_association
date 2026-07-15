<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location:../index.php");
    exit();
}
require_once __DIR__ . '/../config/database.php';

if (isset($_GET['member'])) {
    $id = (int)$_GET['member'];
    mysqli_query($conn, "UPDATE users SET role='member' WHERE id='$id'");
    header("Location:users.php");
    exit();
}

if (isset($_GET['user'])) {
    $id = (int)$_GET['user'];
    mysqli_query($conn, "UPDATE users SET role='user' WHERE id='$id'");
    header("Location:users.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id' AND role!='admin'");
    header("Location:users.php");
    exit();
}

$keyword = trim($_GET['keyword'] ?? '');
$roleFilter = $_GET['role'] ?? '';

$where = "WHERE 1=1";

if ($keyword != "") {
    $keyword = mysqli_real_escape_string($conn, $keyword);
    $where .= " AND(
username LIKE '%$keyword%'
OR email LIKE '%$keyword%'
OR phone LIKE '%$keyword%'
)";
}

if ($roleFilter != "") {
    $roleFilter = mysqli_real_escape_string($conn, $roleFilter);
    $where .= " AND role='$roleFilter'";
}

$limit = 20;
$page = max(1, (int)($_GET['page'] ?? 1));
$start = ($page - 1) * $limit;

$result = mysqli_query($conn, "
SELECT *
FROM users
$where
ORDER BY id DESC
LIMIT $start,$limit
");

$total = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(*) total
FROM users
$where
"));

$totalPage = ceil($total['total'] / $limit);

$totalUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) t FROM users"))['t'];
$totalAdmin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) t FROM users WHERE role='admin'"))['t'];
$totalMember = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) t FROM users WHERE role='member'"))['t'];
$totalNormal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) t FROM users WHERE role='user'"))['t'];
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI';
        }

        body {
            background: #eef2f7;
            padding: 20px;
            overflow-x: hidden;
        }

        h1 {
            font-size: 48px;
            color: #ff7300;
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            font-size: 18px;
            color: #666;
            margin-bottom: 18px;
        }

        .card span {
            font-size: 44px;
            font-weight: bold;
            color: #ff7300;
        }

        .search-box {
            background: #fff;
            padding: 18px;
            border-radius: 18px;
            display: flex;
            gap: 15px;
            align-items: center;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .08);
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .search-box input {
            flex: 1;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
        }

        .search-box select {
            width: 200px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            cursor: pointer;
        }

        .btn {
            padding: 13px 22px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            transition: .3s;
        }

        .btn-search {
            background: #0d6efd;
        }

        .btn-search:hover {
            background: #0b5ed7;
        }

        .btn-refresh {
            background: #6c757d;
        }

        .btn-refresh:hover {
            background: #5c636a;
        }

        .table-box {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #ff7a00;
            color: #fff;
            padding: 16px;
            font-size: 15px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #eee;
            text-align: center;
            vertical-align: middle;
        }

        tr:hover {
            background: #fafafa;
        }

        .role-admin,
        .role-member,
        .role-user {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 30px;
            color: #fff;
            font-size: 13px;
            font-weight: bold;
        }

        .role-admin {
            background: #dc3545;
        }

        .role-member {
            background: #198754;
        }

        .role-user {
            background: #0d6efd;
        }

        .avatar {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .15);
            transition: .3s;
        }

        .avatar:hover {
            transform: scale(1.12);
            box-shadow: 0 5px 15px rgba(0, 0, 0, .25);
        }

        .action-btn {
            padding: 8px 14px;
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
            margin: 2px;
            transition: .3s;
        }

        .edit {
            background: #ffc107;
            color: #000;
        }

        .edit:hover {
            background: #e0a800;
        }

        .member {
            background: #198754;
        }

        .member:hover {
            background: #157347;
        }

        .user {
            background: #dc3545;
        }

        .user:hover {
            background: #bb2d3b;
        }

        .delete {
            background: #212529;
        }

        .delete:hover {
            background: #000;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 25px;
        }

        .pagination a {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border-radius: 10px;
            text-decoration: none;
            color: #0d6efd;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .pagination a:hover {
            background: #0d6efd;
            color: #fff;
        }

        .pagination .active {
            background: #0d6efd;
            color: #fff;
        }

        @media(max-width:1000px) {

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media(max-width:700px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .search-box {
                flex-direction: column;
            }

            .search-box input,
            .search-box select,
            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="cards">

        <div class="card">
            <h3>Tổng tài khoản</h3>
            <span><?= number_format($totalUser) ?></span>
        </div>

        <div class="card">
            <h3>Quản trị viên</h3>
            <span><?= number_format($totalAdmin) ?></span>
        </div>

        <div class="card">
            <h3>Hội viên</h3>
            <span><?= number_format($totalMember) ?></span>
        </div>

        <div class="card">
            <h3>Người dùng</h3>
            <span><?= number_format($totalNormal) ?></span>
        </div>

    </div>

    <form method="get" class="search-box">

        <input
            type="text"
            name="keyword"
            placeholder="Tìm theo tên, email hoặc số điện thoại..."
            value="<?= htmlspecialchars($keyword) ?>">

        <select
            name="role"
            onchange="this.form.submit()">
            <option value="">Tất cả vai trò</option>

            <option
                value="admin"
                <?= $roleFilter == "admin" ? "selected" : "" ?>>
                Quản trị viên
            </option>

            <option
                value="member"
                <?= $roleFilter == "member" ? "selected" : "" ?>>
                Hội viên
            </option>

            <option
                value="user"
                <?= $roleFilter == "user" ? "selected" : "" ?>>
                Người dùng
            </option>

        </select>

        <button
            class="btn btn-search">
            🔍 Tìm kiếm
        </button>

        <a
            href="users.php"
            class="btn btn-refresh">
            Làm mới
        </a>

    </form>

    <div class="table-box">

        <table>

            <tr>
                <th width="40">
                    <input type="checkbox" id="checkAll">
                </th>
                <th>ID</th>
                <th>Avatar</th>
                <th>Tài khoản</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Vai trò</th>
                <th>Ngày tạo</th>
                <th width="270">
                    Thao tác
                </th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td>

                        <input
                            type="checkbox"
                            class="rowCheck">
                    </td>
                    <td><?= $row['id'] ?></td>

                    <td>

                        <?php if (!empty($row['avatar'])) { ?>

                            <img
                                src="../uploads/avatars/<?= htmlspecialchars($row['avatar']) ?>"
                                class="avatar"
                                onclick="showAvatar('../uploads/avatars/<?= htmlspecialchars($row['avatar']) ?>')">

                        <?php } else { ?>

                            <img
                                src="../assets/images/avatar/default.png"
                                class="avatar">

                        <?php } ?>

                    </td>

                    <td>
                        <b><?= htmlspecialchars($row['username']) ?></b>
                    </td>

                    <td>
                        <?= $row['email'] ?: '<span style="color:#999;">Chưa cập nhật</span>' ?>
                    </td>

                    <td>
                        <?= $row['phone'] ?: '<span style="color:#999;">Chưa cập nhật</span>' ?>
                    </td>

                    <td>
                        <?php

                        if ($row['role'] == "admin") {

                            echo '<span class="role-admin">ADMIN</span>';
                        } elseif ($row['role'] == "member") {

                            echo '<span class="role-member">HỘI VIÊN</span>';
                        } else {

                            echo '<span class="role-user">NGƯỜI DÙNG</span>';
                        }

                        ?>
                    </td>

                    <td>
                        <?= date("d/m/Y", strtotime($row['created_at'])) ?><br>
                        <?= date("H:i", strtotime($row['created_at'])) ?>
                    </td>

                    <td>
                        <?php if ($row['role'] != 'admin') { ?>
                            <a
                                href="?member=<?= $row['id'] ?>"
                                class="action-btn member"
                                onclick="return confirm('Duyệt tài khoản này thành hội viên?')"
                                <?= $row['role'] == 'member' ? 'style="display:none;"' : '' ?>>
                                ✔ Duyệt
                            </a>

                            <a
                                href="?user=<?= $row['id'] ?>"
                                class="action-btn user"
                                onclick="return confirm('Hủy quyền hội viên?')"
                                <?= $row['role'] == 'user' ? 'style="display:none;"' : '' ?>>
                                ✖ Hủy
                            </a>

                            <a
                                href="edit_user.php?id=<?= $row['id'] ?>"
                                class="action-btn edit">
                                ✏ Sửa
                            </a>

                            <a
                                href="?delete=<?= $row['id'] ?>"
                                class="action-btn delete"
                                onclick="return confirm('Bạn chắc chắn muốn xóa tài khoản này?')">
                                🗑 Xóa
                            </a>

                        <?php } else { ?>
                            <span style="color:#888;font-weight:bold;">Không được thao tác</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <div class="pagination">

        <?php if ($page > 1) { ?>

            <a href="?page=<?= $page - 1 ?>&keyword=<?= urlencode($keyword) ?>&role=<?= $roleFilter ?>">
                «
            </a>

        <?php } ?>

        <?php for ($i = 1; $i <= $totalPage; $i++) { ?>
            <a
                href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&role=<?= $roleFilter ?>"
                class="<?= $page == $i ? 'active' : '' ?>">
                <?= $i ?>
            </a>

        <?php } ?>

        <?php if ($page < $totalPage) { ?>

            <a href="?page=<?= $page + 1 ?>&keyword=<?= urlencode($keyword) ?>&role=<?= $roleFilter ?>">
                »
            </a>

        <?php } ?>
    </div>

    <div id="avatarModal">

        <img id="avatarImage">

    </div>

    <style>
        #avatarModal {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .88);
            justify-content: center;
            align-items: center;
            z-index: 99999;
            cursor: pointer;
        }

        #avatarImage {
            max-width: 500px;
            max-height: 500px;
            border-radius: 15px;
            box-shadow: 0 0 35px rgba(0, 0, 0, .4);
        }
    </style>

    <script>
        document.getElementById("checkAll").onclick = function() {
            document.querySelectorAll(".rowCheck").forEach(function(item) {
                item.checked = document.getElementById("checkAll").checked;
            });
        };

        function showAvatar(src) {
            document.getElementById("avatarModal").style.display = "flex";
            document.getElementById("avatarImage").src = src;
        }

        document.getElementById("avatarModal").onclick = function() {
            this.style.display = "none";

        };
    </script>
</body>

</html>