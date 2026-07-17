<?php
session_start();
require_once "../../../../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$keyword = "";
$attraction_id = 0;

if (isset($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
}

if (isset($_GET['attraction_id'])) {
    $attraction_id = (int)$_GET['attraction_id'];
}

/*Danh sách khu vui chơi*/
$attractions = mysqli_query($conn, "
SELECT attraction_id,attraction_name
FROM attractions
WHERE user_id='$user_id'
ORDER BY attraction_name
");

/*Query*/
$sql = "
SELECT
t.*,
a.attraction_name
FROM attraction_tickets t
INNER JOIN attractions a
ON t.attraction_id=a.attraction_id
WHERE a.user_id='$user_id'
";

if ($attraction_id > 0) {

    $sql .= " AND t.attraction_id='$attraction_id' ";
}

if ($keyword != "") {

    $sql .= "
    AND(
        t.ticket_name LIKE '%$keyword%'
        OR t.ticket_type LIKE '%$keyword%'
    )
    ";
}

$sql .= " ORDER BY a.attraction_name,t.price ASC ";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Danh sách giá vé</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI";
        }

        body {
            background: #eef2f7;
            padding: 30px;
        }

        h2 {
            font-size: 30px;
            margin-bottom: 25px;
            color: #0d6efd;
        }

        .top-box {

            background: #fff;
            padding: 22px;
            border-radius: 18px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);

        }

        .search-group {

            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;

        }

        .search-group select,
        .search-group input {

            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;

        }

        .search-group select {

            width: 280px;

        }

        .search-group input {

            width: 320px;

        }

        .btn {

            padding: 13px 22px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            color: #fff;

        }

        .btn-search {

            background: #0d6efd;

        }

        .btn-refresh {

            background: #6c757d;

        }

        .ticket-list {

            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;

        }

        .ticket-card {

            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
            transition: .3s;

        }

        .ticket-card:hover {

            transform: translateY(-5px);

        }

        .ticket-card img {

            width: 100%;
            height: 200px;
            object-fit: cover;

        }

        .content {

            padding: 18px;

        }

        .attraction {

            display: inline-block;
            background: #0d6efd;
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 12px;

        }

        .title {

            font-size: 22px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 12px;

        }

        .info {

            margin: 8px 0;
            color: #444;
            line-height: 1.6;

        }

        .price {

            font-size: 24px;
            font-weight: bold;
            color: #dc3545;
            margin: 15px 0;

        }

        .status {

            display: inline-block;
            padding: 8px 16px;
            background: #28a745;
            color: #fff;
            border-radius: 20px;
            font-size: 13px;

        }

        .btn-view {

            display: inline-block;
            margin-top: 18px;
            padding: 10px 18px;
            background: #17a2b8;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;

        }

        .btn-view:hover {

            background: #138496;

        }

        .empty {

            background: #fff;
            padding: 35px;
            border-radius: 15px;
            font-size: 18px;
            text-align: center;
            color: #666;

        }
    </style>

</head>

<body>
    <div class="top-box">

        <form method="GET">

            <div class="search-group">

                <select
                    name="attraction_id"
                    onchange="this.form.submit()">

                    <option value="0">
                        Tất cả khu vui chơi
                    </option>

                    <?php
                    mysqli_data_seek($attractions, 0);

                    while ($a = mysqli_fetch_assoc($attractions)) {
                    ?>

                        <option
                            value="<?= $a['attraction_id'] ?>"
                            <?= $attraction_id == $a['attraction_id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($a['attraction_name']) ?>

                        </option>

                    <?php } ?>

                </select>

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên vé..."
                    value="<?= htmlspecialchars($keyword) ?>">

                <button
                    type="submit"
                    class="btn btn-search">

                    Tìm kiếm

                </button>

                <a
                    href="list.php"
                    class="btn btn-refresh">

                    Làm mới

                </a>

            </div>

        </form>

    </div>

    <?php if (mysqli_num_rows($result) == 0) { ?>

        <div class="empty">

            Chưa có giá vé nào.

        </div>

    <?php } else { ?>

        <div class="ticket-list">

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <?php

                if (!empty($row['image']) && file_exists("../../../../" . $row['image'])) {

                    $image = "../../../../" . $row['image'];
                } else {

                    $image = "../../../../assets/images/no-image.png";
                }

                ?>

                <div class="ticket-card">

                    <img src="<?= $image ?>">

                    <div class="content">

                        <div class="attraction">

                            🎡
                            <?= htmlspecialchars($row['attraction_name']) ?>

                        </div>

                        <div class="title">

                            <?= htmlspecialchars($row['ticket_name']) ?>

                        </div>

                        <div class="info">

                            🎟
                            <strong>Loại vé:</strong>

                            <?= htmlspecialchars($row['ticket_type']) ?>

                        </div>

                        <div class="price">

                            <?= number_format($row['price']) ?> VNĐ

                        </div>

                        <div class="info">

                            👤
                            <strong>Đối tượng:</strong>

                            <?= htmlspecialchars($row['age_group']) ?>

                        </div>

                        <div class="info">

                            🕒
                            <strong>Thời gian:</strong>

                            <?= htmlspecialchars($row['valid_time']) ?>

                        </div>

                        <div class="info">

                            📌
                            <strong>Trạng thái:</strong>

                            <span class="status">

                                <?= htmlspecialchars($row['status']) ?>

                            </span>

                        </div>

                        <a
                            href="view.php?id=<?= $row['ticket_id'] ?>"
                            class="btn-view">
                            👁 Xem chi tiết
                        </a>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } ?>
    <script>
        const attraction = document.querySelector("select[name='attraction_id']");
        const keyword = document.querySelector("input[name='keyword']");

        attraction.addEventListener("change", function() {

            let url = "list.php?attraction_id=" + this.value;

            if (keyword.value.trim() != "") {

                url += "&keyword=" + encodeURIComponent(keyword.value);

            }

            location.href = url;

        });
    </script>

</body>

</html>