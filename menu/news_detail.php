<?php

require_once __DIR__ . '/../config/database.php';

$id = (int)$_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM news WHERE news_id = $id"
);

$news = mysqli_fetch_assoc($result);

if (!$news) {
    die("Không tìm thấy bài viết");
}

/* Bài viết liên quan */
$related = mysqli_query(
    $conn,
    "SELECT *
     FROM news
     WHERE news_id != $id
     ORDER BY news_id DESC
     LIMIT 3"
);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $news['title']; ?></title>
    <link rel="stylesheet" href="../styles.css">
</head>

<body>

    <?php include '../header/header.php'; ?>

    <div class="article-container">

        <a href="news.php" class="back-btn">
            ← Quay lại Tin tức
        </a>

        <!-- Ảnh đại diện -->
        <?php if (!empty($news['image'])) { ?>
            <img
                src="<?php echo $news['image']; ?>"
                class="article-image"
                alt="<?php echo $news['title']; ?>">
        <?php } ?>

        <!-- Nội dung bài viết -->
        <div class="article-content">

            <h1 class="article-title">
                <?php echo $news['title']; ?>
            </h1>

            <div class="article-date">
                📅 <?php echo date("d/m/Y", strtotime($news['created_at'])); ?>
            </div>

            <div class="article-text">
                <?php echo nl2br($news['content']); ?>
            </div>

        </div>


        <!-- Bài viết liên quan -->
        <div class="related-news">

            <h2>📰 Bài viết liên quan</h2>

            <div class="related-grid">

                <?php while ($item = mysqli_fetch_assoc($related)) { ?>

                    <div class="related-card">

                        <img
                            src="<?php echo !empty($item['image']) ? $item['image'] : 'https://picsum.photos/500/300'; ?>">

                        <div class="related-card-content">

                            <a href="news_detail.php?id=<?php echo $item['news_id']; ?>">
                                <?php echo $item['title']; ?>
                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <?php include '../header/footer.php'; ?>

</body>

</html>