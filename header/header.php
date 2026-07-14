<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiệp Hội Du Lịch Phú Thọ</title>

    <link rel="stylesheet" href="/tourism_association/styles.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
</head>

<body>

    <header>

        <div class="header-container">

            <div class="logo">
                <img src="https://travelviet.net/cdn-cgi/image/width=52,quality=80,metadata=none,height=50,fit=cover,format=auto/https://images.travelviet.net/vietnam/upload_s3/6002/logo-new-mobi-1775468413.webp">
            </div>

            <div class="header-content">
                <h1>HIỆP HỘI DU LỊCH PHÚ THỌ</h1>
                <p>Hệ thống quản lý hội viên và hoạt động du lịch</p>
            </div>

            <div class="language-switcher" onclick="toggleLangMenu()">
                🌐 Language ▼

                <div class="language-menu" id="langMenu">

                    <a href="#" onclick="resetTranslate();return false;">
                        <img src="https://flagcdn.com/w20/vn.png">
                        Tiếng Việt
                    </a>

                    <a href="#" onclick="doGTranslate('vi|en');return false;">
                        <img src="https://flagcdn.com/w20/us.png">
                        English
                    </a>

                    <a href="#" onclick="doGTranslate('vi|zh-CN');return false;">
                        <img src="https://flagcdn.com/w20/cn.png">
                        Chinese
                    </a>

                    <a href="#" onclick="doGTranslate('vi|ja');return false;">
                        <img src="https://flagcdn.com/w20/jp.png">
                        Japanese
                    </a>

                    <a href="#" onclick="doGTranslate('vi|ko');return false;">
                        <img src="https://flagcdn.com/w20/kr.png">
                        Korean
                    </a>

                </div>

            </div>

        </div>

    </header>

    <nav>

        <a href="/tourism_association/index.php">Trang chủ</a>

        <a href="/tourism_association/menu/news.php">
            Tin tức
        </a>

        <a href="/tourism_association/menu/events.php">
            Sự kiện
        </a>

        <a href="/tourism_association/menu/tourism.php">
            Điểm đến du lịch
        </a>

        <a href="/tourism_association/menu/foods.php">
            Ẩm thực
        </a>

        <a href="/tourism_association/menu/gallery.php">
            Thư viện ảnh
        </a>

        <a href="/tourism_association/admin/members/index.php">
            Hội viên
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <?php

            require_once __DIR__ . '/../config/database.php';

            $uid = (int)$_SESSION['user_id'];

            $headerUser = mysqli_fetch_assoc(
                mysqli_query(
                    $conn,
                    "SELECT avatar
        FROM users
        WHERE id=$uid"
                )
            );

            /* LINK QUẢN LÝ DOANH NGHIỆP */

            $memberLink = "/tourism_association/admin/members/my_business.php";

            if ($_SESSION['role'] == "member") {

                $request = mysqli_fetch_assoc(
                    mysqli_query(
                        $conn,
                        "SELECT member_type
            FROM member_requests
            WHERE user_id=$uid
            AND status='approved'
            LIMIT 1"
                    )
                );

                if ($request) {

                    switch (strtolower(trim($request['member_type']))) {

                        case "khách sạn":
                        case "hotel":

                            $memberLink = "/tourism_association/admin/members/hotels/my_hotel.php";
                            break;

                        case "nhà hàng":
                        case "restaurant":

                            $memberLink = "/tourism_association/admin/members/restaurants/my_restaurant.php";
                            break;

                        case "lữ hành":
                        case "agency":

                            $memberLink = "/tourism_association/admin/members/travel_agencies/my_travel.php";
                            break;

                        case "khu vui chơi":
                        case "attraction":

                            $memberLink = "/tourism_association/admin/members/attractions/my_attraction.php";
                            break;
                    }
                }
            }

            ?>

            <div class="user-dropdown">

                <button class="user-btn">

                    <?php if (!empty($headerUser['avatar'])) { ?>

                        <img
                            src="/tourism_association/uploads/avatars/<?php echo $headerUser['avatar']; ?>"
                            class="header-avatar">

                    <?php } else { ?>

                        <span class="header-avatar-icon">👤</span>

                    <?php } ?>

                    <?php echo $_SESSION['username']; ?> ▼

                </button>

                <div class="dropdown-content">

                    <a href="/tourism_association/login/profile.php">
                        Thông tin cá nhân
                    </a>

                    <?php if ($_SESSION['role'] == "admin") { ?>

                        <a href="/tourism_association/admin/dashboard.php">
                            Dashboard
                        </a>

                    <?php } elseif ($_SESSION['role'] == "member") { ?>

                        <a href="<?= $memberLink ?>">
                            Quản lý doanh nghiệp
                        </a>

                    <?php } ?>

                    <a href="/tourism_association/login/logout.php">
                        Đăng xuất
                    </a>

                </div>

            </div>

        <?php else: ?>

            <a href="/tourism_association/login/login.php">
                Đăng nhập
            </a>

        <?php endif; ?>

    </nav>

    <div id="google_translate_element" style="display:none"></div>

    <script>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'vi'
            }, 'google_translate_element');
        }

        function doGTranslate(langPair) {

            var lang = langPair.split('|')[1];

            var interval = setInterval(function() {

                var select = document.querySelector('.goog-te-combo');

                if (select) {

                    select.value = lang;
                    select.dispatchEvent(new Event('change'));

                    clearInterval(interval);

                }

            }, 500);

        }
    </script>

    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <script>
        function toggleLangMenu() {

            document.getElementById("langMenu").classList.toggle("show");

        }

        document.addEventListener("click", function(e) {

            if (!e.target.closest(".language-switcher")) {

                document.getElementById("langMenu").classList.remove("show");

            }

        });

        function resetTranslate() {

            document.cookie = "googtrans=/vi/vi;path=/";

            location.reload();

        }
    </script>