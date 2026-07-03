```php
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
            width: 260px;
            background: #dce8f6;
            padding: 30px;
            min-height: 100vh;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 18px;
            margin-bottom: 15px;
            background: white;
            border-radius: 18px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            text-align: center;
            transition: .3s;
        }

        .sidebar a:hover {
            background: #0d6efd;
            color: white;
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

        <a href="edit.php?id=<?= $first_id ?>">
            📝 Cập nhật thông tin
        </a>

        <a href="view.php?id=<?= $first_id ?>">
            🏨 Thông tin sản phẩm
        </a>

        <a href="/tourism_association/login/logout.php">
            🚪 Đăng xuất
        </a>

    </div>

    <div class="main">

        <div class="top-box">

            <form method="GET">

                <div class="search-group">

                    <input
                        type="text"
                        name="keyword"
                        placeholder="Tìm khách sạn..."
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
                        class="btn btn-edit">

                        Sửa

                    </a>

                    <a
                        href="delete.php?id=<?= $first_id ?>"
                        class="btn btn-delete"
                        onclick="return confirm('Bạn chắc chắn muốn xóa?')">

                        Xóa

                    </a>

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

                            <img src="<?= $image ?>">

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

                                <?= $row['status'] ?>

                            </span>

                        </td>

                        <td>

                            <a
                                class="btn-view"
                                href="view.php?id=<?= $row['hotel_id'] ?>">

                                Xem chi tiết

                            </a>

                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

    <?php include '../../../uploads/translate.php'; ?>

</body>

</html>
```