<?php
session_start();
require_once "../../../../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

/* Danh sách công ty */
$agencyList = mysqli_query($conn, "
SELECT agency_id,agency_name
FROM travel_agencies
WHERE user_id='$user_id'
ORDER BY agency_name
");

if (mysqli_num_rows($agencyList) == 0) {
    die("Bạn chưa có công ty lữ hành.");
}

/* Công ty đang chọn */
if (isset($_GET['agency_id'])) {
    $agency_id = (int)$_GET['agency_id'];
} else {
    mysqli_data_seek($agencyList, 0);
    $firstAgency = mysqli_fetch_assoc($agencyList);
    $agency_id = $firstAgency['agency_id'];
}

/* Tìm kiếm */
$keyword = "";

$sql = "
SELECT *
FROM travel_tours
WHERE agency_id='$agency_id'
";

if (isset($_GET['keyword']) && $_GET['keyword'] != "") {

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $sql .= "
    AND(
        tour_name LIKE '%$keyword%'
        OR destination LIKE '%$keyword%'
        OR departure_place LIKE '%$keyword%'
    )
    ";
}

$sql .= " ORDER BY tour_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Quản lý tour</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Segoe UI;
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
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
        }

        .search-group {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-group select {
            width: 260px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
        }

        .search-group input {
            width: 320px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .btn {
            padding: 13px 18px;
            border: none;
            border-radius: 10px;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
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
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0d6efd;
            color: #fff;
            padding: 16px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: center;
            vertical-align: middle;
        }

        img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .status {
            display: inline-block;
            background: #28a745;
            color: #fff;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
        }

        .btn-view {
            background: #17a2b8;
            color: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>

<body>

    <div class="top-box">
        <form method="GET">

            <div class="search-group">

                <select name="agency_id" onchange="this.form.submit()">

                    <?php
                    mysqli_data_seek($agencyList, 0);
                    while ($agency = mysqli_fetch_assoc($agencyList)) {
                    ?>

                        <option
                            value="<?= $agency['agency_id'] ?>"
                            <?= $agency['agency_id'] == $agency_id ? "selected" : ""; ?>>

                            <?= htmlspecialchars($agency['agency_name']) ?>

                        </option>

                    <?php } ?>

                </select>

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên tour..."
                    value="<?= htmlspecialchars($keyword) ?>">

                <button class="btn btn-search">
                    Tìm kiếm
                </button>

                <a
                    href="add.php?agency_id=<?= $agency_id ?>"
                    class="btn btn-add">
                    + Thêm tour
                </a>

                <button
                    type="button"
                    class="btn btn-edit"
                    onclick="editTour()">
                    Sửa
                </button>

                <button
                    type="button"
                    class="btn btn-delete"
                    onclick="deleteTour()">
                    Xóa
                </button>

                <a
                    href="index.php"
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
                    <input
                        type="checkbox"
                        id="checkAll">
                </th>

                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên tour</th>
                <th>Điểm đến</th>
                <th>Khởi hành</th>
                <th>Thời gian</th>
                <th>Giá</th>
                <th>Trạng thái</th>
                <th>Xem</th>
            </tr>

            <?php
            while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <tr>
                    <td>

                        <input
                            type="checkbox"
                            class="tour-check"
                            value="<?= $row['tour_id'] ?>">
                    </td>

                    <td>

                        <?= $row['tour_id'] ?>

                    </td>

                    <td>

                        <?php

                        if (!empty($row['image'])) {

                            $image = "../../../../" . $row['image'];
                        } else {

                            $image = "../../../../assets/images/tours/default.jpg";
                        }

                        ?>

                        <img src="<?= $image ?>">
                    </td>

                    <td>
                        <?= htmlspecialchars($row['tour_name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['destination']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['departure_place']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['duration']) ?>
                    </td>

                    <td>
                        <?= number_format($row['price']) ?> VNĐ
                    </td>

                    <td>
                        <span class="status">

                            <?= htmlspecialchars($row['status']) ?>

                        </span>
                    </td>

                    <td>
                        <a
                            class="btn-view"
                            href="view.php?id=<?= $row['tour_id'] ?>">
                            Xem
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>
    <script>
        function getSelectedTours() {

            let ids = [];

            document
                .querySelectorAll(".tour-check:checked")
                .forEach(function(item) {

                    ids.push(item.value);

                });

            return ids;

        }

        /*Sửa*/
        function editTour() {

            let ids = getSelectedTours();

            if (ids.length == 0) {

                alert("Vui lòng chọn một tour.");

                return;

            }

            if (ids.length > 1) {

                alert("Chỉ được sửa một tour.");

                return;

            }

            location.href = "edit.php?id=" + ids[0];

        }

        /*Xóa*/

        function deleteTour() {
            let ids = getSelectedTours();

            if (ids.length == 0) {

                alert("Vui lòng chọn tour cần xóa.");

                return;

            }

            if (!confirm("Bạn chắc chắn muốn xóa?")) {

                return;

            }

            location.href = "delete.php?ids=" + ids.join(",");

        }

        /*Chọn tất cả*/
        document.getElementById("checkAll").onchange = function() {

            document.querySelectorAll(".tour-check").forEach(function(item) {

                item.checked = this.checked;

            }, this);

        };

        document.querySelector("input[name='keyword']").addEventListener("keypress", function(e) {

            if (e.key === "Enter") {

                e.preventDefault();

                this.form.submit();

            }
        });

        function deleteTour() {
            let ids = getSelectedTours();

            if (ids.length == 0) {
                alert("Vui lòng chọn tour cần xóa.");
                return;
            }

            if (!confirm("Bạn chắc chắn muốn xóa?")) {
                return;
            }

            location.href = "delete.php?ids=" + ids.join(",");
        }
    </script>
</body>

</html>