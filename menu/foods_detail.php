<?php

require_once __DIR__ . '/../config/database.php';

$id = (int)$_GET['id'];

/* Lấy thông tin món ăn */
$result = mysqli_query(
    $conn,
    "SELECT *
     FROM foods
     WHERE food_id = $id"
);

$food = mysqli_fetch_assoc($result);

if (!$food) {
    die("Không tìm thấy món ăn");
}

/* Nhà hàng đang phục vụ món này */
$restaurants = mysqli_query(
    $conn,
    "
    SELECT DISTINCT r.*
    FROM restaurants r
    JOIN restaurant_menu rm
    ON r.restaurant_id = rm.restaurant_id
    WHERE rm.dish_name = '{$food['name']}'
    "
);

/* Món ăn liên quan */
$related = mysqli_query(
    $conn,
    "SELECT *
     FROM foods
     WHERE food_id != $id
     ORDER BY food_id DESC
     LIMIT 6"
);

include '../header/header.php';

?>
<link rel="stylesheet" href="../styles.css">
<div class="article-container">

    <a href="foods.php" class="back-btn">
        ← Quay lại Ẩm thực
    </a>

    <img
        src="<?php echo $food['image']; ?>"
        class="article-image">

    <div class="article-content">

        <span class="tourism-category">
            Đặc sản địa phương
        </span>

        <h1 class="article-title">
            <?php echo $food['name']; ?>
        </h1>

        <div class="article-date">
            📍 <?php echo $food['province']; ?>
        </div>

        <div class="article-text">
            <?php echo nl2br($food['description']); ?>
        </div>

    </div>

    <!-- Nhà hàng phục vụ -->

    <div class="related-news">
        <h2>🍽 Nhà hàng đang phục vụ</h2>
        <div class="related-grid">

            <?php
            if (mysqli_num_rows($restaurants) > 0) {
                while ($r = mysqli_fetch_assoc($restaurants)) {
            ?>

                    <div class="related-card">

                        <div class="related-card-content">

                            <h3>
                                <?php echo $r['restaurant_name']; ?>
                            </h3>

                            <p>
                                📍 <?php echo $r['address']; ?>
                            </p>

                            <p>
                                ☎ <?php echo $r['phone']; ?>
                            </p>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p>Hiện chưa có nhà hàng nào đăng ký phục vụ món ăn này.</p>";
            }
            ?>
        </div>
    </div>

    <!-- Món ăn liên quan -->

    <div class="related-news">

        <h2>🍽 Món ăn khác</h2>

        <div class="related-grid">

            <?php while ($item = mysqli_fetch_assoc($related)) { ?>

                <div class="related-card">

                    <img
                        src="<?php echo $item['image']; ?>"
                        alt="<?php echo $item['name']; ?>">

                    <div class="related-card-content">

                        <a href="foods_detail.php?id=<?php echo $item['food_id']; ?>">
                            <?php echo $item['name']; ?>
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php include '../header/footer.php'; ?>