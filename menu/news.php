<?php

require_once __DIR__ . '/../config/database.php';
include '../header/header.php';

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
        ĐẾM TỔNG BÀI
=========================*/

$totalResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
    FROM news"
);

$totalRows = mysqli_fetch_assoc($totalResult)['total'];

$totalPages = ceil($totalRows / $limit);

/*=========================
        LẤY DỮ LIỆU
=========================*/

$news = mysqli_query(
    $conn,
    "SELECT *
    FROM news
    ORDER BY news_id DESC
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
        Tin tức Du lịch
    </title>

    <link
        rel="stylesheet"
        href="../styles.css">

</head>

<body>

    <div class="news-banner">

        <h1>
            TIN TỨC DU LỊCH
        </h1>

        <p>
            Cập nhật những thông tin mới nhất về du lịch Việt Nam
        </p>

    </div>

    <div class="container">

        <a
            href="../index.php"
            class="back-home">

            ← Quay về trang chủ

        </a>

        <div class="news-grid">

            <?php while ($row = mysqli_fetch_assoc($news)) { ?>

                <div class="news-card">

                    <a
                        href="news_detail.php?id=<?= $row['news_id']; ?>">

                        <div class="news-image-wrapper">

                            <img
                                src="<?= $row['image']; ?>"
                                class="news-image"
                                alt="<?= $row['title']; ?>">

                        </div>

                    </a>

                    <div class="news-content">

                        <div class="news-date">

                            <?= date("d/m/Y", strtotime($row['created_at'])); ?>

                        </div>

                        <h3>

                            <a
                                href="news_detail.php?id=<?= $row['news_id']; ?>">

                                <?= $row['title']; ?>

                            </a>

                        </h3>

                        <p>

                            <?= mb_substr(strip_tags($row['content']), 0, 120); ?>...

                        </p>

                        <a
                            href="news_detail.php?id=<?= $row['news_id']; ?>"
                            class="btn">

                            Đọc tiếp →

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

                    <a href="?page=<?= $page - 1 ?>">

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

                    <a href="?page=<?= $page + 1 ?>">

                        Sau ›

                    </a>

                    <a href="?page=<?= $totalPages ?>">

                        Cuối »

                    </a>

                <?php } ?>

            </div>

        <?php } ?>

    </div>

</body>

</html>

<?php include '../header/footer.php'; ?>