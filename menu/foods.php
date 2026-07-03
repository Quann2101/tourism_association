<?php

require_once __DIR__ . '/../config/database.php';

$foods = mysqli_query(
    $conn,
    "SELECT * FROM foods
     ORDER BY food_id DESC"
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
                <a href="foods_detail.php?id=<?php echo $food['food_id']; ?>">
                    <img
                        src="<?php echo $food['image']; ?>"
                        class="tourism-image">
                </a>

                <div class="tourism-content">
                    <span class="tourism-category">
                        Đặc sản
                    </span>
                    <h3>

                        <a href="foods_detail.php?id=<?php echo $food['food_id']; ?>">
                            <?php echo $food['name']; ?>
                        </a>
                    </h3>

                    <p class="food-desc">
                        <?php
                        echo mb_substr(
                            strip_tags($food['description']),
                            0,
                            80
                        );
                        ?>
                        ...
                    </p>

                    <a
                        href="foods_detail.php?id=<?php echo $food['food_id']; ?>"
                        class="btn">
                        Xem chi tiết
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php include '../header/footer.php'; ?>