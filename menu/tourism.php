<?php
require_once __DIR__ . '/../config/database.php';

/* Tìm kiếm */
$keyword = $_GET['keyword'] ?? '';

/* Lọc danh mục */
$category = $_GET['category'] ?? '';

$where = "WHERE 1";

if(!empty($keyword)){
    $where .= " AND name LIKE '%$keyword%'";
}

if(!empty($category)){
    $where .= " AND category = '$category'";
}

/* Danh sách địa điểm */
$tourism = mysqli_query(
    $conn,
    "SELECT *
     FROM tourism
     $where
     ORDER BY tourism_id DESC"
);

/* Địa điểm nổi bật */
$featured = mysqli_query(
    $conn,
    "SELECT *
     FROM tourism
     ORDER BY tourism_id DESC
     LIMIT 4"
);

?>
<?php include '../header/header.php'; ?>

<link rel="stylesheet" href="../styles.css">

<div class="tourism-banner">
    <h1>🌏 ĐIỂM ĐẾN DU LỊCH</h1>
    <p>
        Khám phá những địa danh nổi tiếng trên khắp Việt Nam
    </p>
</div>

<div class="container">
    <!-- TÌM KIẾM -->
    <form method="GET" class="search-box">
        <input
            type="text"
            name="keyword"
            placeholder="Tìm địa điểm du lịch..."
            value="<?php echo $keyword; ?>"
        >

        <select name="category">
            <option value="">Tất cả danh mục</option>
            <option value="Tâm linh">Tâm linh</option>
            <option value="Sinh thái">Sinh thái</option>
            <option value="Biển đảo">Biển đảo</option>
            <option value="Ẩm thực">Ẩm thực</option>
            <option value="Làng nghề">Làng nghề</option>
        </select>

        <button type="submit">
            Tìm kiếm
        </button>
    </form>

    <!-- ĐỊA ĐIỂM NỔI BẬT -->
    <div class="section-title">
        🔥 Địa điểm nổi bật
    </div>

    <div class="featured-grid">
        <?php while($hot = mysqli_fetch_assoc($featured)){ ?>
            <a
                href="tourism_detail.php?id=<?php echo $hot['tourism_id']; ?>"
                class="featured-card"
            >
                <img src="<?php echo $hot['image']; ?>">
                <div class="featured-overlay">
                    <?php echo $hot['name']; ?>
                </div>
            </a>
        <?php } ?>
    </div>

    <!-- DANH SÁCH -->
    <div class="section-title">
        Tất cả địa điểm
    </div>

    <div class="tourism-grid">

        <?php while($row = mysqli_fetch_assoc($tourism)){ ?>

            <div class="tourism-card">

                <a href="tourism_detail.php?id=<?php echo $row['tourism_id']; ?>">
                    <img
                        src="<?php echo $row['image']; ?>"
                        class="tourism-image"
                    >
                </a>

                <div class="tourism-content">
                    <span class="tourism-category">
                        <?php echo $row['category']; ?>
                    </span>
                    <h3>

                        <a href="tourism_detail.php?id=<?php echo $row['tourism_id']; ?>">
                            <?php echo $row['name']; ?>
                        </a>
                    </h3>

                    <p>
                        <?php echo $row['province']; ?>
                    </p>

                    <a
                        href="tourism_detail.php?id=<?php echo $row['tourism_id']; ?>"
                        class="btn"
                    >
                        Xem chi tiết
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php include '../header/footer.php'; ?>