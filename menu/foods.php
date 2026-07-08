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

/* Tổng số bài */

$totalResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
    FROM foods"
);

$totalRows = mysqli_fetch_assoc($totalResult)['total'];

$totalPages = ceil($totalRows / $limit);

/* Lấy dữ liệu */

$foods = mysqli_query(
    $conn,
    "SELECT *
    FROM foods
    ORDER BY food_id DESC
    LIMIT $start,$limit"
);

?>

<link rel="stylesheet" href="../styles.css">

<?php include '../header/header.php'; ?>

<div class="tourism-banner">

    <h1>🍜 ẨM THỰC ĐỊA PHƯƠNG</h1>

    <p>
        Khám phá những món ăn đặc sản nổi tiếng
    </p>

</div>

<div class="container">

    <div class="tourism-grid">

        <?php while ($food = mysqli_fetch_assoc($foods)) { ?>

            <div class="tourism-card">

                <a href="foods_detail.php?id=<?= $food['food_id']; ?>">

                    <img
                        src="<?= $food['image']; ?>"
                        class="tourism-image">

                </a>

                <div class="tourism-content">

                    <span class="tourism-category">

                        Đặc sản

                    </span>

                    <h3>

                        <a href="foods_detail.php?id=<?= $food['food_id']; ?>">

                            <?= $food['name']; ?>

                        </a>

                    </h3>

                    <p class="food-desc">

                        <?= mb_substr(strip_tags($food['description']),0,80) ?>...

                    </p>

                    <a
                        href="foods_detail.php?id=<?= $food['food_id']; ?>"
                        class="btn">

                        Xem chi tiết

                    </a>

                </div>

            </div>

        <?php } ?>

    </div>

    <?php if ($totalPages > 1) { ?>

        <div class="pagination">

            <!-- Đầu -->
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
            $endPage   = min($totalPages, $page + 2);

            if ($startPage > 1) {

                echo '<span>...</span>';

            }

            for($i = $startPage; $i <= $endPage; $i++) {

            ?>

                <a
                    href="?page=<?= $i ?>"
                    class="<?= ($page==$i)?'active':'' ?>">

                    <?= $i ?>

                </a>

            <?php } ?>

            <?php

            if ($endPage < $totalPages) {

                echo '<span>...</span>';

            }

            ?>

            <!-- Sau -->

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