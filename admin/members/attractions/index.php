<?php
session_start();

require_once '../../../config/database.php';

$user_id = (int)$_SESSION['user_id'];

$keyword = "";

if (isset($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql = "
        SELECT *
        FROM attractions
        WHERE attraction_name LIKE '%$keyword%'
        OR attraction_type LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
    ";
} else {

    $sql = "
        SELECT *
        FROM attractions
    ";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Quản lý Khu vui chơi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        /*TOP BAR*/
        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .top-bar h2 {
            font-size: 34px;
            font-weight: 700;
            color: #2c3e50;
            white-space: nowrap;
        }

        /*SEARCH*/
        .search-box {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .search-box input {
            width: 320px;
            height: 42px;
            padding: 0 15px;
            border: none;
            border-radius: 10px;
            outline: none;
            background: white;
            font-size: 14px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .search-box input:focus {
            box-shadow: 0 5px 15px rgba(111, 66, 193, .25);
        }

        .search-box button {
            height: 42px;
            padding: 0 18px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #6f42c1, #8e44ad);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .search-box button:hover {
            transform: translateY(-2px);
        }

        .btn-refresh {
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 18px;
            border-radius: 10px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-refresh:hover {
            background: #545b62;
        }

        /*BUTTON RIGHT*/
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .btn {
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 16px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-add {
            background: linear-gradient(135deg, #e83e8c, #c2185b);
        }

        .btn-back {
            background: linear-gradient(135deg, #007bff, #0d6efd);
        }

        /*TABLE*/
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        table th {
            background: linear-gradient(135deg, #6f42c1, #8e44ad);
            color: white;
            padding: 16px;
            text-align: center;
            border-right: 1px solid rgba(255, 255, 255, .25);
            font-size: 15px;
        }

        table th:last-child {
            border-right: none;
        }

        table td {
            padding: 16px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
            border-right: 1px solid #e9ecef;
        }

        table td:last-child {
            border-right: none;
        }

        table tr:hover {
            background: #faf7ff;
        }

        /*IMAGE*/
        table img {
            width: 150px;
            height: 95px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .18);
        }

        /*STATUS*/
        .status {
            display: inline-block;
            min-width: 110px;
            padding: 8px 16px;
            background: #28a745;
            color: white;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
        }

        /*ACTION BUTTON*/
        .btn-edit {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            background: #ffc107;
            color: #222;
            text-decoration: none;
            font-weight: 600;
            margin: 2px;
            transition: .3s;
        }

        .btn-edit:hover {
            background: #ffca2c;
        }

        .btn-delete {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            font-weight: 600;
            margin: 2px;
            transition: .3s;
        }

        .btn-delete:hover {
            background: #bb2d3b;
        }

        .btn-view {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            background: #17a2b8;
            color: white;
            text-decoration: none;
            font-weight: 600;
            margin: 2px;
            transition: .3s;
        }

        .btn-view:hover {
            background: #138496;
        }

        /*COLUMN WIDTH*/
        th:nth-child(1),
        td:nth-child(1) {
            width: 60px;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 180px;
        }

        th:nth-child(3) {
            width: 260px;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 170px;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 120px;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 260px;
        }

        td:last-child {
            white-space: nowrap;
        }

        /*GOOGLE*/
        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        .skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="top-bar">
            <h2>🎡 Quản lý Khu vui chơi</h2>

            <form method="GET" class="search-box">
                <input
                    type="text"
                    name="keyword"
                    placeholder="🔍 Tìm khu vui chơi..."
                    value="<?= $keyword ?>">

                <button type="submit">
                    🔍 Tìm kiếm
                </button>

                <a href="index.php" class="btn-refresh">
                    ↻ Làm mới
                </a>
            </form>

            <div class="action-buttons">

                <a href="add.php" class="btn btn-add">
                    + Thêm khu vui chơi
                </a>

                <a href="../index.php" class="btn btn-back">
                    ← Hội viên
                </a>

            </div>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên khu vui chơi</th>
                <th>Giá vé người lớn</th>
                <th>Giá vé trẻ em</th>
                <th>Mở cửa</th>
                <th>Đóng cửa</th>
                <th>Công suất</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['attraction_id'] ?></td>
                    <td>
                        <?php
                        if (!empty($row['image'])) {
                            $image = "../../../" . $row['image'];
                        } else {
                            $image = "../../../assets/images/attractions/default.jpg";
                        }
                        ?>
                        <img
                            src="<?= $image ?>"
                            width="120"
                            height="80"
                            style="
                            object-fit:cover;
                            border-radius:8px;
                            box-shadow:0 2px 6px rgba(0,0,0,0.2);
                            ">
                    </td>

                    <td>
                        <a href="view.php?id=<?= $row['attraction_id'] ?>&from=index">
                            <?= $row['attraction_name'] ?>
                        </a>
                    </td>

                    <td><?= number_format($row['adult_ticket']) ?> VNĐ</td>
                    <td><?= number_format($row['child_ticket']) ?> VNĐ</td>
                    <td><?= $row['open_time'] ?></td>
                    <td><?= $row['close_time'] ?></td>
                    <td><?= $row['capacity'] ?> khách</td>
                    <td>
                        <span class="status">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                    <td>
                        <a
                            href="edit.php?id=<?= $row['attraction_id'] ?>"
                            class="btn-edit">
                            Sửa
                        </a>

                        <a
                            href="delete.php?id=<?= $row['attraction_id'] ?>"
                            class="btn-delete"
                            onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                            Xóa
                        </a>

                        <a
                            href="view.php?id=<?= $row['attraction_id'] ?>&from=index"
                            class="btn-view">
                            Xem chi tiết
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <?php include '../../../uploads/translate.php'; ?>
</body>

</html>