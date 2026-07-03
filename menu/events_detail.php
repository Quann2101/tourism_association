<?php

require_once __DIR__ . '/../config/database.php';
$id = (int)$_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT *
     FROM events
     WHERE event_id = $id"
);

$event = mysqli_fetch_assoc($result);

if (!$event) {
    die("Không tìm thấy sự kiện");
}

/* Sự kiện liên quan */
$related = mysqli_query(
    $conn,
    "SELECT *
     FROM events
     WHERE event_id != $id
     ORDER BY event_date ASC
     LIMIT 3"
);

?>
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
    <title>

        <?php echo $event['event_name']; ?>
    </title>
    <link rel="stylesheet" href="../styles.css">
</head>

<body>

    <?php include '../header/header.php'; ?>
    <div class="article-container">

        <a href="events.php" class="back-btn">
            ← Quay lại sự kiện
        </a>

        <img
            src="<?php echo !empty($event['image']) ? $event['image'] : 'https://picsum.photos/1200/500'; ?>"
            class="article-image">

        <div class="article-content">
            <h1 class="article-title">
                <?php echo $event['event_name']; ?>
            </h1>

            <div class="article-date">
                <?php echo date("d/m/Y", strtotime($event['event_date'])); ?>
                &nbsp;&nbsp;&nbsp;
                <?php echo $event['location']; ?>
            </div>

            <div class="article-text">
                <?php echo nl2br($event['description']); ?>
            </div>
        </div>

        <div class="related-news">
            <h2>Sự kiện liên quan</h2>
            <div class="related-grid">
                <?php while ($item = mysqli_fetch_assoc($related)) { ?>
                    <div class="related-card">
                        <img
                            src="<?php echo !empty($item['image']) ? $item['image'] : 'https://picsum.photos/500/300'; ?>">
                        <div class="related-card-content">

                            <a href="events_detail.php?id=<?php echo $item['event_id']; ?>">
                                <?php echo $item['event_name']; ?>
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    </div>
    <?php include '../header/footer.php'; ?>
</body>
</html>