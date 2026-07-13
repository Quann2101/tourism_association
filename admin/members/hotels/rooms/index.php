<?php
session_start();
require_once '../../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

/* Lấy danh sách khách sạn */

$hotelList = mysqli_query($conn, "
SELECT hotel_id, hotel_name
FROM hotels
WHERE user_id='$user_id'
ORDER BY hotel_name
");

if (mysqli_num_rows($hotelList) == 0) {
    die("Bạn chưa có khách sạn.");
}

/* Khách sạn đang chọn */

if (isset($_GET['hotel_id'])) {

    $hotel_id = (int)$_GET['hotel_id'];
} else {

    mysqli_data_seek($hotelList, 0);

    $firstHotel = mysqli_fetch_assoc($hotelList);

    $hotel_id = $firstHotel['hotel_id'];
}

/*Tìm kiếm*/
$keyword = "";

$sql = "
SELECT *
FROM hotel_rooms
WHERE hotel_id='$hotel_id'
";

if (isset($_GET['keyword']) && $_GET['keyword'] != "") {

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $sql .= "
    AND(
        room_name LIKE '%$keyword%'
        OR room_type LIKE '%$keyword%'
    )
    ";
}

$sql .= "
ORDER BY room_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Quản lý phòng</title>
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
        }

        .search-group select {
            width: 260px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
        }
    </style>

</head>

<body>

    <div class="top-box">
        <form method="GET">

            <div class="search-group">

                <!-- Chọn khách sạn -->
                <select name="hotel_id" onchange="this.form.submit()">
                    <?php
                    mysqli_data_seek($hotelList, 0);

                    while ($hotel = mysqli_fetch_assoc($hotelList)) {
                    ?>
                        <option
                            value="<?= $hotel['hotel_id'] ?>"
                            <?= $hotel['hotel_id'] == $hotel_id ? "selected" : "" ?>>

                            <?= htmlspecialchars($hotel['hotel_name']) ?>

                        </option>
                    <?php } ?>

                </select>

                <!-- Ô tìm kiếm -->
                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên phòng..."
                    value="<?= htmlspecialchars($keyword) ?>">

                <button class="btn btn-search">
                    Tìm kiếm
                </button>

                <a
                    href="add.php?hotel_id=<?= $hotel_id ?>"
                    class="btn btn-add">
                    + Thêm phòng
                </a>

                <button
                    type="button"
                    class="btn btn-edit"
                    onclick="editRoom()">
                    Sửa
                </button>

                <button
                    type="button"
                    class="btn btn-delete"
                    onclick="deleteRoom()">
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
                <th>Tên phòng</th>
                <th>Loại</th>
                <th>Giá</th>
                <th>Sức chứa</th>
                <th>Diện tích</th>
                <th>Số lượng</th>
                <th>Trạng thái</th>
                <th>Xem</th>

            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td>
                        <input
                            type="checkbox"
                            class="room-check"
                            value="<?= $row['room_id'] ?>">
                    </td>

                    <td>
                        <?= $row['room_id'] ?>
                    </td>

                    <td>
                        <?php
                        if (!empty($row['image'])) {

                            $image = "../../../../" . $row['image'];
                        } else {

                            $image = "../../../../assets/images/rooms/default.jpg";
                        }

                        ?>
                        <img src="<?= $image ?>">
                    </td>

                    <td>
                        <?= htmlspecialchars($row['room_name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['room_type']) ?>
                    </td>

                    <td>
                        <?= number_format($row['room_price']) ?> VNĐ
                    </td>

                    <td>
                        <?= $row['capacity'] ?> người
                    </td>

                    <td>
                        <?= $row['room_area'] ?> m²
                    </td>

                    <td>
                        <?= $row['quantity'] ?>
                    </td>

                    <td>
                        <span class="status">
                            <?= $row['status'] ?>
                        </span>
                    </td>

                    <td>
                        <a
                            class="btn-view"
                            href="view.php?id=<?= $row['room_id'] ?>">
                            Xem
                        </a>
                    </td>

                </tr>
            <?php } ?>
        </table>
    </div>
    <script>
        function getSelectedRooms() {

            let ids = [];

            document
                .querySelectorAll(".room-check:checked")
                .forEach(function(item) {

                    ids.push(item.value);

                });

            return ids;

        }

        /*Sửa*/
        function editRoom() {
            let ids = getSelectedRooms();

            if (ids.length == 0) {

                alert("Vui lòng chọn một phòng.");

                return;

            }

            if (ids.length > 1) {

                alert("Chỉ được sửa một phòng.");

                return;

            }
            location.href = "edit.php?id=" + ids[0];
        }

        /*Xóa*/
        function deleteRoom() {

            let ids = getSelectedRooms();

            if (ids.length == 0) {

                alert("Vui lòng chọn phòng cần xóa.");

                return;

            }

            if (!confirm("Bạn chắc chắn muốn xóa?")) {

                return;

            }

            location.href = "delete.php?ids=" + ids.join(",");

        }

        /*Chọn tất cả*/
        document.getElementById("checkAll").onchange = function() {

            document.querySelectorAll(".room-check").forEach(function(item) {

                item.checked = this.checked;

            }, this);

        };
    </script>

</body>

</html>