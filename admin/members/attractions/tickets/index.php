<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

/* Lấy danh sách khu vui chơi */
$attractionList = mysqli_query($conn, "
SELECT attraction_id,attraction_name
FROM attractions
WHERE user_id='$user_id'
ORDER BY attraction_name
");

if (mysqli_num_rows($attractionList) == 0) {
    die("Bạn chưa có khu vui chơi.");
}

/* Khu vui chơi đang chọn */
if (isset($_GET['attraction_id'])) {

    $attraction_id = (int)$_GET['attraction_id'];
} else {

    mysqli_data_seek($attractionList, 0);

    $first = mysqli_fetch_assoc($attractionList);

    $attraction_id = $first['attraction_id'];
}

/* Tìm kiếm */
$keyword = "";

$sql = "
SELECT *
FROM attraction_tickets
WHERE attraction_id='$attraction_id'
";

if (isset($_GET['keyword']) && trim($_GET['keyword']) != "") {

    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql .= "
    AND(
        ticket_name LIKE '%$keyword%'
        OR ticket_type LIKE '%$keyword%'
        OR age_group LIKE '%$keyword%'
    )
    ";
}

$sql .= " ORDER BY ticket_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Quản lý giá vé</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: #eef2f7;
            padding: 30px;
        }

        .top-box {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .search-group {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-group select {
            width: 280px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
            outline: none;
        }

        .search-group input {
            width: 320px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
        }

        .search-group input:focus,
        .search-group select:focus {
            border-color: #0d6efd;
        }

        .btn {
            padding: 13px 18px;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: .25s;
        }

        .btn:hover {
            opacity: .9;
        }

        .btn-search {
            background: #0d6efd;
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

        .table-box {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0d6efd;
            color: #fff;
            padding: 16px;
            font-size: 15px;
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }

        .status {
            display: inline-block;
            padding: 8px 16px;
            background: #28a745;
            color: #fff;
            border-radius: 25px;
            font-size: 13px;
        }

        .btn-view {
            display: inline-block;
            padding: 8px 15px;
            background: #17a2b8;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn-view:hover {
            background: #138496;
        }

        @media(max-width:1200px) {

            .search-group {
                flex-wrap: wrap;
            }

            .search-group input,
            .search-group select {
                width: 100%;
            }

        }
    </style>

</head>

<body>

    <div class="top-box">

        <form method="GET">

            <div class="search-group">

                <select name="attraction_id" onchange="this.form.submit()">

                    <?php
                    mysqli_data_seek($attractionList, 0);

                    while ($attraction = mysqli_fetch_assoc($attractionList)) {
                    ?>

                        <option
                            value="<?= $attraction['attraction_id'] ?>"
                            <?= $attraction['attraction_id'] == $attraction_id ? "selected" : "" ?>>

                            <?= htmlspecialchars($attraction['attraction_name']) ?>

                        </option>

                    <?php } ?>

                </select>

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên vé..."
                    value="<?= htmlspecialchars($keyword) ?>">

                <button
                    class="btn btn-search">
                    🔍 Tìm kiếm
                </button>

                <a
                    href="add.php?attraction_id=<?= $attraction_id ?>"
                    class="btn btn-add">
                    ➕ Thêm vé
                </a>

                <button
                    type="button"
                    class="btn btn-edit"
                    onclick="editTicket()">
                    📝 Sửa
                </button>

                <button
                    type="button"
                    class="btn btn-delete"
                    onclick="deleteTicket()">
                    🗑 Xóa
                </button>

                <a
                    href="index.php"
                    class="btn btn-refresh">
                    ↻ Làm mới
                </a>

            </div>

        </form>

    </div>

    <div class="table-box">

        <table>

            <tr>

                <th width="45">

                    <input
                        type="checkbox"
                        id="checkAll">
                </th>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên vé</th>
                <th>Loại vé</th>
                <th>Giá</th>
                <th>Đối tượng</th>
                <th>Thời gian</th>
                <th>Trạng thái</th>
                <th>Xem</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td>

                        <input
                            type="checkbox"
                            class="ticket-check"
                            value="<?= $row['ticket_id'] ?>">

                    </td>

                    <td>

                        <?= $row['ticket_id'] ?>

                    </td>

                    <td>

                        <?php

                        if (!empty($row['image'])) {

                            $image = "../../../../" . $row['image'];
                        } else {

                            $image = "../../../../assets/images/tickets/default.jpg";
                        }

                        ?>

                        <img src="<?= $image ?>">

                    </td>

                    <td>

                        <?= htmlspecialchars($row['ticket_name']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($row['ticket_type']) ?>

                    </td>

                    <td>

                        <b style="color:#dc3545">

                            <?= number_format($row['price']) ?> VNĐ

                        </b>

                    </td>

                    <td>

                        <?= htmlspecialchars($row['age_group']) ?>

                    </td>

                    <td>

                        <?= htmlspecialchars($row['valid_time']) ?>

                    </td>

                    <td>

                        <span class="status">

                            <?= htmlspecialchars($row['status']) ?>

                        </span>

                    </td>

                    <td>

                        <a
                            class="btn-view"
                            href="view.php?id=<?= $row['ticket_id'] ?>">

                            👁 Xem

                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>
    <script>
        function getSelectedTickets() {

            let ids = [];

            document.querySelectorAll(".ticket-check:checked").forEach(function(item) {

                ids.push(item.value);

            });

            return ids;

        }

        /* Sửa */
        function editTicket() {

            let ids = getSelectedTickets();

            if (ids.length == 0) {

                alert("Vui lòng chọn một vé.");

                return;

            }

            if (ids.length > 1) {

                alert("Chỉ được sửa một vé.");

                return;

            }

            location.href = "edit.php?id=" + ids[0];

        }

        /* Xóa */
        function deleteTicket() {

            let ids = getSelectedTickets();

            if (ids.length == 0) {

                alert("Vui lòng chọn vé cần xóa.");

                return;

            }

            if (!confirm("Bạn chắc chắn muốn xóa các vé đã chọn?")) {

                return;

            }

            location.href = "delete.php?ids=" + ids.join(",");

        }

        /* Chọn tất cả */
        document.getElementById("checkAll").onchange = function() {

            document.querySelectorAll(".ticket-check").forEach(function(item) {

                item.checked = this.checked;

            }, this);

        };

        /* Enter để tìm kiếm */
        document.querySelector("input[name='keyword']").addEventListener("keypress", function(e) {

            if (e.key === "Enter") {

                e.preventDefault();

                document.forms[0].submit();

            }

        });
    </script>
</body>

</html>