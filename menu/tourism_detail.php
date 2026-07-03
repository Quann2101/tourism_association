<?php

require_once __DIR__ . '/../config/database.php';

$id = (int)$_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM tourism
     WHERE tourism_id = $id"
);

$place = mysqli_fetch_assoc($result);

if (!$place) {
    die("Không tìm thấy địa điểm");
}

?>

<link rel="stylesheet" href="../styles.css">

<?php include '../header/header.php'; ?>

<div class="article-container">

    <a href="tourism.php" class="back-btn">
        ← Quay lại danh sách
    </a>

    <img
        src="<?php echo $place['image']; ?>"
        class="article-image">

    <div class="article-content">

        <h1 class="article-title">

            <?php echo $place['name']; ?>
        </h1>

        <div class="article-date">
            <?php echo $place['province']; ?>
        </div>

        <div class="article-text">
            <?php echo nl2br($place['description']); ?>
        </div>

        <h2 style="margin-top:40px;">
            Bản đồ
        </h2>

        <iframe
            src="<?php echo $place['map_link']; ?>"
            width="100%"
            height="450"
            style="border:0;border-radius:15px;"
            loading="lazy">
        </iframe>
    </div>
</div>

<!-- Địa điểm liên quan -->
<div class="related-news">

    <h2>📍 Địa điểm liên quan</h2>

    <div class="related-grid">

        <div class="related-card">
            <img src="https://images.unsplash.com/photo-1528127269322-539801943592">
            <div class="related-card-content">
                <a href="#">Địa điểm khác</a>
            </div>
        </div>

        <div class="related-card">
            <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
            <div class="related-card-content">
                <a href="#">Địa điểm khác</a>
            </div>
        </div>

    </div>
</div>
<?php include '../header/footer.php'; ?>