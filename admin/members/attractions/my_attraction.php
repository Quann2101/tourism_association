<?php
session_start();

require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$keyword = "";

if (isset($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    AND (
        attraction_name LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
        OR attraction_type LIKE '%$keyword%'
    )
    ";
} else {

    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    ";
}

$result = mysqli_query($conn, $sql);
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
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .top-bar h2 {
            font-size: 34px;
            font-weight: 700;
            color: #2c3e50;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .top-bar>div:last-child {
            display: flex;
            gap: 12px;
            flex-shrink: 0;
        }

        /*SEARCH BOX*/
        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            justify-content: center;
        }

        .search-box input {
            width: 300px;
            padding: 12px 16px;
            border: none;
            border-radius: 12px;
            background: #fff;
            font-size: 14px;
            outline: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .search-box input:focus {
            box-shadow: 0 8px 20px rgba(23, 162, 184, .25);
            transform: translateY(-2px);
        }

        .search-box button,
        .btn-refresh {
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;
        }

        .search-box button {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: #fff;
        }

        .search-box button:hover {
            transform: translateY(-2px);
        }

        .btn-refresh {
            background: #6c757d;
            color: #fff;
            text-decoration: none;
        }

        .btn-refresh:hover {
            background: #545b62;
        }

        /*BUTTON*/
        .btn {
            padding: 12px 22px;
            color: #fff;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: .3s;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-add {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .btn-back {
            background: linear-gradient(135deg, #6c757d, #5a6268);
        }

        .btn-edit {
            display: inline-block;
            background: #ffc107;
            color: #222;
            padding: 9px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-edit:hover {
            background: #ffca2c;
        }

        .btn-delete {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 9px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-delete:hover {
            background: #bb2d3b;
        }

        .btn-view {
            display: inline-block;
            background: linear-gradient(135deg, #17a2b8, #0d6efd);
            color: #fff;
            padding: 9px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-view:hover {
            transform: translateY(-2px);
        }

        /*TABLE*/
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        table th {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: #fff;
            padding: 18px;
            text-align: center;
            font-size: 15px;
            border-right: 1px solid rgba(255, 255, 255, .25);
        }

        table th:last-child {
            border-right: none;
        }

        table td {
            padding: 18px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #edf1f5;
            border-right: 1px solid #edf1f5;
        }

        table td:last-child {
            border-right: none;
        }

        table tr:hover {
            background: #f4fcfd;
        }

        table img {
            width: 170px;
            height: 110px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        /*STATUS*/
        .status {
            display: inline-block;
            min-width: 120px;
            padding: 10px 18px;
            background: #28a745;
            color: #fff;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(40, 167, 69, .25);
        }

        /*COLUMN WIDTH*/
        th:nth-child(1),
        td:nth-child(1) {
            width: 70px;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 180px;
        }

        th:nth-child(3),
        td:nth-child(3) {
            width: 260px;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 170px;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 150px;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 150px;
        }

        th:nth-child(7),
        td:nth-child(7) {
            width: 140px;
        }

        th:nth-child(8),
        td:nth-child(8) {
            width: 260px;
        }

        td:last-child {
            white-space: nowrap;
        }

        td:last-child a {
            margin: 2px;
        }

        /*GOOGLE TRANSLATE*/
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
            <h2>🎡 Khu vui chơi của tôi</h2>
            <form method="GET" class="search-box">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm khu vui chơi..."
                    value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit">
                    Tìm kiếm
                </button>

                <a
                    href="my_attraction.php"
                    class="btn btn-back">
                    Làm mới
                </a>
            </form>

            <div>
                <a
                    href="add.php"
                    class="btn"
                    style="background:#28a745;">
                    + Thêm khu vui chơi
                </a>

                <a
                    href="../index.php"
                    class="btn btn-back">
                    ← Quản lý doanh nghiệp
                </a>
            </div>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên khu vui chơi</th>
                <th>Loại hình</th>
                <th>Giá vé NL</th>
                <th>Giá vé TE</th>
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
                            style="object-fit:cover;border-radius:8px;">
                    </td>

                    <td>
                        <a href="view.php?id=<?= $row['attraction_id'] ?>&from=my">
                            <?= htmlspecialchars($row['attraction_name']) ?>
                        </a>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['attraction_type']) ?>
                    </td>

                    <td>
                        <?= number_format((float)$row['adult_ticket']) ?> VNĐ
                    </td>

                    <td>
                        <?= number_format((float)$row['child_ticket']) ?> VNĐ
                    </td>

                    <td>
                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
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
                            href="view.php?id=<?= $row['attraction_id'] ?>&from=my"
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