<?php

require_once __DIR__ . '/../config/database.php';

/*=========================
        PHÂN TRANG
=========================*/

$limit = 12;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$start = ($page - 1) * $limit;

/*=========================
        ĐẾM TỔNG
=========================*/

$totalResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
    FROM events"
);

$totalRows = mysqli_fetch_assoc($totalResult)['total'];

$totalPages = ceil($totalRows / $limit);

/*=========================
        LẤY DỮ LIỆU
=========================*/

$events = mysqli_query(
    $conn,
    "SELECT *
    FROM events
    ORDER BY event_date ASC
    LIMIT $start,$limit"
);

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Sự kiện & Lễ hội
    </title>

    <link
        rel="stylesheet"
        href="../styles.css">

</head>

<body>

<?php include '../header/header.php'; ?>

<div class="page-banner">

    <h1>
        SỰ KIỆN & LỄ HỘI
    </h1>

    <p>
        Cập nhật các sự kiện, lễ hội và hoạt động du lịch trên toàn quốc
    </p>

</div>

<div class="container">

    <a
        href="../index.php"
        class="back-btn">

        Quay về trang chủ

    </a>

    <div class="news-grid">

        <?php while ($row = mysqli_fetch_assoc($events)) { ?>

            <div class="news-card">

                <a
                    href="events_detail.php?id=<?= $row['event_id']; ?>">

                    <img
                        src="<?= !empty($row['image']) ? $row['image'] : 'https://picsum.photos/600/400'; ?>"
                        class="news-image">

                </a>

                <div class="news-content">

                    <div class="event-date">

                        <?= date("d/m/Y", strtotime($row['event_date'])); ?>

                    </div>

                    <h3>

                        <a
                            href="events_detail.php?id=<?= $row['event_id']; ?>">

                            <?= $row['event_name']; ?>

                        </a>

                    </h3>

                    <p>

                        <?= $row['location']; ?>

                    </p>

                    <p>

                        <?= mb_substr(strip_tags($row['description']),0,120); ?>...

                    </p>

                    <a
                        href="events_detail.php?id=<?= $row['event_id']; ?>"
                        class="read-more">

                        Xem chi tiết →

                    </a>

                </div>

            </div>

        <?php } ?>

    </div>

    <?php if ($totalPages > 1) { ?>

        <div class="pagination">

            <?php if ($page > 1) { ?>

                <a href="?page=1">

                    « Đầu

                </a>

                <a href="?page=<?= $page-1 ?>">

                    ‹ Trước

                </a>

            <?php } ?>

            <?php

            $startPage = max(1, $page - 2);
            $endPage = min($totalPages, $page + 2);

            if ($startPage > 1) {
                echo "<span>...</span>";
            }

            for ($i = $startPage; $i <= $endPage; $i++) {

            ?>

                <a
                    href="?page=<?= $i ?>"
                    class="<?= ($page == $i) ? 'active' : '' ?>">

                    <?= $i ?>

                </a>

            <?php } ?>

            <?php

            if ($endPage < $totalPages) {
                echo "<span>...</span>";
            }

            ?>

            <?php if ($page < $totalPages) { ?>

                <a href="?page=<?= $page+1 ?>">

                    Sau ›

                </a>

                <a href="?page=<?= $totalPages ?>">

                    Cuối »

                </a>

            <?php } ?>

        </div>

    <?php } ?>

</div>

<?php include '../header/footer.php'; ?>

</body>

</html>