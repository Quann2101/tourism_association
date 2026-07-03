<?php
require_once __DIR__ . '/../config/database.php';
include '../header/header.php';

$news = mysqli_query(
    $conn,
    "SELECT * FROM news ORDER BY news_id DESC"
);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin tức Du lịch</title>
    <link rel="stylesheet" href="../styles.css">
</head>

<body>

    <div class="news-banner">
        <h1>TIN TỨC DU LỊCH</h1>
        <p>Cập nhật những thông tin mới nhất về du lịch Việt Nam</p>
    </div>

    <div class="container">

        <a href="../index.php" class="back-home">
            ← Quay về trang chủ
        </a>

        <div class="news-grid">

            <?php while ($row = mysqli_fetch_assoc($news)) { ?>

                <div class="news-card">

                    <a href="news_detail.php?id=<?php echo $row['news_id']; ?>">

                        <div class="news-image-wrapper">

                            <img
                                src="<?php echo $row['image']; ?>"
                                class="news-image"
                                alt="<?php echo $row['title']; ?>">
                        </div>
                    </a>

                    <div class="news-content">

                        <div class="news-date">
                            <?php echo date("d/m/Y", strtotime($row['created_at'])); ?>
                        </div>

                        <h3>
                            <a href="news_detail.php?id=<?php echo $row['news_id']; ?>">
                                <?php echo $row['title']; ?>
                            </a>
                        </h3>

                        <p>
                            <?php
                            echo mb_substr(
                                strip_tags($row['content']),
                                0,
                                120
                            );
                            ?>...
                        </p>

                        <a
                            href="news_detail.php?id=<?php echo $row['news_id']; ?>"
                            class="btn">
                            Đọc tiếp →
                        </a>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</body>

</html>
<?php include '../header/footer.php'; ?>