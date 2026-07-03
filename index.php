<?php

require_once __DIR__ . '/config/database.php';
include 'header/header.php';

/* Hôi viên */
$hotels = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM hotels")
);

$restaurants = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM restaurants")
);

$attractions = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM attractions")
);

$travel_agencies = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM travel_agencies")
);

$memberTotalHome =
    $hotels['total'] +
    $restaurants['total'] +
    $attractions['total'] +
    $travel_agencies['total'];

/* Tin tức mới nhất */
$news = mysqli_query(
    $conn,
    "SELECT * FROM news
     ORDER BY news_id DESC
     LIMIT 3"
);

/* Sự kiện mới nhất */
$events = mysqli_query(
    $conn,
    "SELECT * FROM events
     ORDER BY event_date ASC
     LIMIT 3"
);

/* Địa điểm nổi bật */
$featuredPlaces = mysqli_query(
    $conn,
    "SELECT *
     FROM tourism
     ORDER BY views DESC, tourism_id DESC
     LIMIT 3"
);

/* Món ăn nổi bật */
$foods = mysqli_query(
    $conn,
    "SELECT * FROM foods
 ORDER BY food_id DESC
 LIMIT 3"
);

/* Thống kê */
$totalMembers = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM members")
);

$totalEvents = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM events")
);

$totalNews = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM news")
);

?>

<!DOCTYPE html>
<html lang="vi">

<section class="banner-slider">

    <div class="slide active">
        <img src="https://media.baocaobang.vn/upload/image/202503/medium/135012_den_hung_vung_dat_to_linh_thieng_23295027.jpg">
        <div class="slide-overlay"></div>

        <div class="slide-content">
            <h2>Khám Phá Việt Nam</h2>
            <p>
                Kết nối doanh nghiệp du lịch và quảng bá điểm đến Việt Nam.
            </p>
        </div>
    </div>

    <div class="slide">
        <img src="https://booking.muongthanh.com/upload_images/images/H%60/den-tho-vua-ly-nam-de.jpg">
        <div class="slide-overlay"></div>

        <div class="slide-content">
            <h2>Du Lịch Bền Vững</h2>
            <p>
                Đồng hành cùng các doanh nghiệp phát triển du lịch xanh.
            </p>
        </div>
    </div>

    <div class="slide">
        <img src="https://booking.muongthanh.com/upload_images/images/H%60/doi-che-long-coc-phu-tho.jpg">
        <div class="slide-overlay"></div>

        <div class="slide-content">
            <h2>Kết Nối Hội Viên</h2>
            <p>
                Xây dựng cộng đồng du lịch Việt Nam vững mạnh.
            </p>
        </div>
    </div>

    <!-- Nút chuyển -->
    <button class="slider-btn prev-btn">&#10094;</button>
    <button class="slider-btn next-btn">&#10095;</button>
    <!-- Dấu chấm -->
    <div class="slider-dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>
</section>

<div class="container">
    <div class="stats">
        <a href="/tourism_association/admin/members/index.php" class="stat-box">
            <h2><?php echo $memberTotalHome; ?></h2>
            <p>👥 Hội viên</p>
        </a>

        <a href="/tourism_association/menu/events.php" class="stat-box">
            <h2><?php echo $totalEvents; ?></h2>
            <p>📅 Sự kiện</p>
        </a>

        <a href="/tourism_association/menu/news.php" class="stat-box">
            <h2><?php echo $totalNews; ?></h2>
            <p>📰 Tin tức</p>
        </a>

    </div>

    <div class="section news-section">
        <div class="section-header">
            <h2> 📰 Tin tức mới nhất</h2>
            <a href="menu/news.php"
                class="view-all-btn">
                Xem tất cả →
            </a>
        </div>
        <div class="news-list">

            <?php
            if (mysqli_num_rows($news) > 0) {

                while ($row = mysqli_fetch_assoc($news)) {
            ?>
                    <div class="news-item">
                        <a href="menu/news_detail.php?id=<?php echo $row['news_id']; ?>">
                            <div class="news-image">
                                <img
                                    src="<?php echo $row['image']; ?>"
                                    alt="<?php echo $row['title']; ?>">
                            </div>
                        </a>

                        <div class="news-content">
                            <div class="news-date">
                                <?php echo date("d/m/Y", strtotime($row['created_at'])); ?>
                            </div>

                            <h3 class="news-title">

                                <a href="menu/news_detail.php?id=<?php echo $row['news_id']; ?>">
                                    <?php echo $row['title']; ?>
                                </a>
                            </h3>

                            <div class="news-desc">
                                <?php
                                echo mb_substr(
                                    strip_tags($row['content']),
                                    0,
                                    120
                                );
                                ?>
                                ...
                            </div>

                            <a
                                href="menu/news_detail.php?id=<?php echo $row['news_id']; ?>"
                                class="read-more">
                                Đọc tiếp →
                            </a>
                        </div>
                    </div>
            <?php
                }
            }
            ?>
        </div>

    </div>

    <div class="section event-section">
        <div class="section-header">

            <h2> 🎉 Sự kiện sắp diễn ra</h2>

            <a href="menu/events.php"
                class="view-all-btn">
                Xem tất cả →
            </a>
        </div>
        <div class="event-list">
            <?php
            if (mysqli_num_rows($events) > 0) {
                while ($event = mysqli_fetch_assoc($events)) {
            ?>
                    <div class="event-item">
                        <div class="event-image">
                            <img
                                src="<?php echo $event['image']; ?>"
                                alt="<?php echo $event['event_name']; ?>">
                        </div>

                        <div class="event-content">

                            <div class="event-date">
                                <?php echo date("d/m/Y", strtotime($event['event_date'])); ?>
                            </div>

                            <h3 class="event-title">
                                <?php echo $event['event_name']; ?>
                            </h3>

                            <div class="event-desc">
                                <?php
                                echo mb_substr(
                                    strip_tags($event['description']),
                                    0,
                                    120
                                );
                                ?>
                                ...
                            </div>

                            <a
                                href="menu/events_detail.php?id=<?php echo $event['event_id']; ?>"
                                class="event-btn">
                                Xem thêm →
                            </a>
                        </div>
                    </div>
            <?php
                }
            } else {

                echo "<p>Chưa có sự kiện.</p>";
            }
            ?>

        </div>

    </div>

    <div class="section tourism-section">

        <div class="section-header">

            <h2>🌍 Địa điểm du lịch nổi bật</h2>

            <a
                href="menu/tourism.php"
                class="view-all-btn">
                Xem tất cả →
            </a>

        </div>

        <div class="tourism-home-grid">

            <?php
            if (mysqli_num_rows($featuredPlaces) > 0) {

                while ($place = mysqli_fetch_assoc($featuredPlaces)) {
            ?>
                    <div class="tourism-home-card">
                        <a href="menu/tourism_detail.php?id=<?php echo $place['tourism_id']; ?>">
                            <img
                                src="<?php echo $place['image']; ?>"
                                alt="<?php echo $place['name']; ?>">
                        </a>

                        <div class="tourism-home-content">
                            <span class="tourism-badge">
                                <?php echo $place['category']; ?>
                            </span>
                            <h3>

                                <a href="menu/tourism_detail.php?id=<?php echo $place['tourism_id']; ?>">
                                    <?php echo $place['name']; ?>
                                </a>
                            </h3>

                            <p>
                                📍 <?php echo $place['province']; ?>
                            </p>

                            <a
                                href="menu/tourism_detail.php?id=<?php echo $place['tourism_id']; ?>"
                                class="tourism-btn">
                                Khám phá →
                            </a>
                        </div>

                    </div>

            <?php
                }
            }
            ?>
        </div>
    </div>

    <div class="section food-section">

        <div class="section-header">
            <h2>🍜 Ẩm thực địa phương</h2>
            <a
                href="menu/foods.php"
                class="view-all-btn">
                Xem tất cả →
            </a>

        </div>

        <div class="tourism-home-grid">

            <?php while ($food = mysqli_fetch_assoc($foods)) { ?>

                <div class="tourism-home-card">

                    <img
                        src="<?php echo $food['image']; ?>">
                    <div class="tourism-home-content">

                        <h3>
                            <?php echo $food['name']; ?>
                        </h3>

                        <p>
                            <?php echo $food['province']; ?>
                        </p>

                        <a
                            href="menu/foods_detail.php?id=<?php echo $food['food_id']; ?>"
                            class="tourism-btn">
                            Xem chi tiết →
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    // slide banner
    document.addEventListener("DOMContentLoaded", function() {

        const slides = document.querySelectorAll(".slide");
        const dots = document.querySelectorAll(".dot");

        const nextBtn = document.querySelector(".next-btn");
        const prevBtn = document.querySelector(".prev-btn");

        let current = 0;

        function showSlide(index) {

            slides.forEach(slide => {
                slide.classList.remove("active");
            });

            dots.forEach(dot => {
                dot.classList.remove("active");
            });

            slides[index].classList.add("active");
            dots[index].classList.add("active");

            current = index;
        }

        function nextSlide() {

            let next = current + 1;

            if (next >= slides.length) {
                next = 0;
            }

            showSlide(next);
        }

        function prevSlide() {

            let prev = current - 1;

            if (prev < 0) {
                prev = slides.length - 1;
            }
            showSlide(prev);
        }

        nextBtn.addEventListener("click", nextSlide);
        prevBtn.addEventListener("click", prevSlide);

        dots.forEach((dot, index) => {
            dot.addEventListener("click", function() {
                showSlide(index);
            });
        });
        setInterval(nextSlide, 5000);
    });
</script>
<?php include __DIR__ . '/header/footer.php'; ?>

</html>