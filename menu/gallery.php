<?php

require_once __DIR__ . '/../config/database.php';

$gallery = mysqli_query(
    $conn,
    "SELECT * FROM gallery
     ORDER BY gallery_id DESC"
);

$category = $_GET['category'] ?? '';
$where = '';

if (!empty($category)) {
    $where = "WHERE category='$category'";
}

$gallery = mysqli_query(
    $conn,
    "SELECT * FROM gallery
     $where
     ORDER BY gallery_id DESC"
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
        class="<?php echo empty($category) ? 'active' : ''; ?>">
        Tất cả
    </a>
    <a href="?category=Du lịch"
        class="<?php echo $category == 'Du lịch' ? 'active' : ''; ?>">
        Du lịch
    </a>

    <a href="?category=Lễ hội"
        class="<?php echo $category == 'Lễ hội' ? 'active' : ''; ?>">
        Lễ hội
    </a>

    <a href="?category=Ẩm thực"
        class="<?php echo $category == 'Ẩm thực' ? 'active' : ''; ?>">
        Ẩm thực
    </a>

    <a href="?category=Văn hóa"
        class="<?php echo $category == 'Văn hóa' ? 'active' : ''; ?>">
        Văn hóa
    </a>
</div>
<div class="container">

    <div class="gallery-grid">
        <?php while ($row = mysqli_fetch_assoc($gallery)) { ?>
            <div class="gallery-card">
                <a
                    href="<?php echo $row['image']; ?>"
                    data-fancybox="gallery"
                    data-caption="<?php echo $row['title']; ?>">

                    <img
                        src="<?php echo $row['image']; ?>"
                        alt="<?php echo $row['title']; ?>">
                </a>

                <div class="gallery-content">

                    <span class="gallery-category">
                        <?php echo $row['category']; ?>
                    </span>

                    <h3>
                        <?php echo $row['title']; ?>
                    </h3>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php include '../header/footer.php'; ?>