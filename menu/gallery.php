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
        LỌC DANH MỤC
=========================*/

$category = $_GET['category'] ?? '';

$where = '';

if (!empty($category)) {
    $where = "WHERE category='" . mysqli_real_escape_string($conn, $category) . "'";
}

/*=========================
        ĐẾM TỔNG
=========================*/

$totalResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM gallery
     $where"
);

$totalRows = mysqli_fetch_assoc($totalResult)['total'];

$totalPages = ceil($totalRows / $limit);

/*=========================
        LẤY DỮ LIỆU
=========================*/

$gallery = mysqli_query(
    $conn,
    "SELECT *
     FROM gallery
     $where
     ORDER BY gallery_id DESC
     LIMIT $start,$limit"
);

include '../header/header.php';
?>

<link rel="stylesheet" href="/tourism_association/styles.css">

<div class="tourism-banner">

    <h1>📷 THƯ VIỆN ẢNH</h1>

    <p>
        Hình ảnh đẹp về du lịch và văn hóa địa phương
    </p>

</div>

<div class="gallery-filter">

    <a href="gallery.php"
        class="<?= empty($category) ? 'active' : ''; ?>">

        Tất cả

    </a>

    <a href="?category=Du lịch"
        class="<?= $category == 'Du lịch' ? 'active' : ''; ?>">

        Du lịch

    </a>

    <a href="?category=Lễ hội"
        class="<?= $category == 'Lễ hội' ? 'active' : ''; ?>">

        Lễ hội

    </a>

    <a href="?category=Ẩm thực"
        class="<?= $category == 'Ẩm thực' ? 'active' : ''; ?>">

        Ẩm thực

    </a>

    <a href="?category=Văn hóa"
        class="<?= $category == 'Văn hóa' ? 'active' : ''; ?>">

        Văn hóa

    </a>

</div>

<div class="container">

    <div class="gallery-grid">

        <?php while ($row = mysqli_fetch_assoc($gallery)) { ?>

            <div class="gallery-card">

                <a
                    href="<?= $row['image']; ?>"
                    data-fancybox="gallery"
                    data-caption="<?= $row['title']; ?>">

                    <img
                        src="<?= $row['image']; ?>"
                        alt="<?= $row['title']; ?>">

                </a>

                <div class="gallery-content">

                    <span class="gallery-category">

                        <?= $row['category']; ?>

                    </span>

                    <h3>

                        <?= $row['title']; ?>

                    </h3>

                </div>

            </div>

        <?php } ?>

    </div>

    <?php if ($totalPages > 1) { ?>

        <div class="pagination">

            <?php if ($page > 1) { ?>

                <a href="?page=1<?= !empty($category) ? '&category=' . urlencode($category) : '' ?>">
                    « Đầu
                </a>

                <a href="?page=<?= $page - 1 ?><?= !empty($category) ? '&category=' . urlencode($category) : '' ?>">
                    ‹ Trước
                </a>

            <?php } ?>

            <?php

            $startPage = max(1, $page - 2);
            $endPage   = min($totalPages, $page + 2);

            if ($startPage > 1) {
                echo "<span>...</span>";
            }

            for ($i = $startPage; $i <= $endPage; $i++) {

            ?>

                <a
                    href="?page=<?= $i ?><?= !empty($category) ? '&category=' . urlencode($category) : '' ?>"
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

                <a href="?page=<?= $page + 1 ?><?= !empty($category) ? '&category=' . urlencode($category) : '' ?>">
                    Sau ›
                </a>

                <a href="?page=<?= $totalPages ?><?= !empty($category) ? '&category=' . urlencode($category) : '' ?>">
                    Cuối »
                </a>

            <?php } ?>

        </div>

    <?php } ?>

</div>

<?php include '../header/footer.php'; ?>