<?php

require_once __DIR__ . '/../config/database.php';

$events = mysqli_query(
    $conn,
    "SELECT * FROM events
     ORDER BY event_date ASC"
);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sự kiện & Lễ hội</title>
    <link rel="stylesheet" href="../styles.css">
</head>

<body>
    <?php include '../header/header.php'; ?>

    <div class="page-banner">

        <h1>SỰ KIỆN & LỄ HỘI</h1>
        <p>
            Cập nhật các sự kiện, lễ hội và hoạt động du lịch trên toàn quốc
        </p>

    </div>

    <div class="container">

        <a href="../index.php" class="back-btn">
            Quay về trang chủ
        </a>

        <div class="news-grid">
            <?php while ($row = mysqli_fetch_assoc($events)) { ?>
                <div class="news-card">
                    <a href="events_detail.php?id=<?php echo $row['event_id']; ?>">
                        <img
                            src="<?php echo !empty($row['image']) ? $row['image'] : 'https://picsum.photos/600/400'; ?>"
                            class="news-image">
                    </a>

                    <div class="news-content">

                        <div class="event-date">
                            <?php echo date("d/m/Y", strtotime($row['event_date'])); ?>
                        </div>

                        <h3>
                            <a href="events_detail.php?id=<?php echo $row['event_id']; ?>">
                                <?php echo $row['event_name']; ?>
                            </a>

                        </h3>

                        <p>
                            <?php echo $row['location']; ?>
                        </p>

                        <p>
                            <?php
                            echo mb_substr(
                                strip_tags($row['description']),
                                0,
                                120
                            );
                            ?>
                            ...
                        </p>
                        <a
                            href="events_detail.php?id=<?php echo $row['event_id']; ?>"
                            class="read-more">
                            Xem chi tiết →
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <?php include '../header/footer.php'; ?>
</body>

</html>