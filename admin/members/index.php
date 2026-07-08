<?php
session_start();
require_once "../../config/database.php";

$role = $_SESSION['role'] ?? 'guest';

/*LỌC HỘI VIÊN*/
$type = $_GET['type'] ?? "all";

// PHÂN TRANG
$limit = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$start = ($page - 1) * $limit;

/*ĐẾM SỐ LƯỢNG*/
$totalHotel = mysqli_num_rows(
    mysqli_query($conn, "SELECT hotel_id FROM hotels")
);

$totalRestaurant = mysqli_num_rows(
    mysqli_query($conn, "SELECT restaurant_id FROM restaurants")
);

$totalAttraction = mysqli_num_rows(
    mysqli_query($conn, "SELECT attraction_id FROM attractions")
);

$totalAgency = mysqli_num_rows(
    mysqli_query($conn, "SELECT agency_id FROM travel_agencies")
);

$totalMember =
    $totalHotel +
    $totalRestaurant +
    $totalAttraction +
    $totalAgency;

/*PHÂN TRANG*/
switch ($type) {

    case "hotel":
        $countSQL = "SELECT COUNT(*) AS total FROM hotels";
        break;

    case "restaurant":
        $countSQL = "SELECT COUNT(*) AS total FROM restaurants";
        break;

    case "attraction":
        $countSQL = "SELECT COUNT(*) AS total FROM attractions";
        break;

    case "agency":
        $countSQL = "SELECT COUNT(*) AS total FROM travel_agencies";
        break;

    default:
        $countSQL = "
        SELECT
        (
            (SELECT COUNT(*) FROM hotels)
            +
            (SELECT COUNT(*) FROM restaurants)
            +
            (SELECT COUNT(*) FROM attractions)
            +
            (SELECT COUNT(*) FROM travel_agencies)
        ) AS total
        ";
}

$countResult = mysqli_query($conn, $countSQL);
$totalRows = mysqli_fetch_assoc($countResult)['total'];

$totalPages = ceil($totalRows / $limit);

/*SQL HIỂN THỊ DỮ LIỆU*/
switch ($type) {

    case "hotel":

        $sql = "
        SELECT
            hotel_id AS id,
            hotel_name AS name,
            address,
            image,
            status,
            hotel_type AS member_type,

            CASE
                WHEN hotel_type='Homestay' THEN '🏡'
                WHEN hotel_type='Village' THEN '🌿'
                ELSE '🏨'
            END AS icon,

            'hotel' AS table_type
        FROM hotels
        ORDER BY hotel_id DESC
        LIMIT $start,$limit

        ";
        break;
    case "restaurant":

        $sql = "

        SELECT
            restaurant_id AS id,
            restaurant_name AS name,
            address,
            image,
            status,
            'Nhà hàng' AS member_type,
            '🍽' AS icon,
            'restaurant' AS table_type
        FROM restaurants
        ORDER BY restaurant_id DESC
        LIMIT $start,$limit

        ";

        break;
    case "attraction":

        $sql = "

        SELECT
            attraction_id AS id,
            attraction_name AS name,
            address,
            image,
            status,
            'Khu vui chơi' AS member_type,
            '🎡' AS icon,
            'attraction' AS table_type
        FROM attractions
        ORDER BY attraction_id DESC
        LIMIT $start,$limit

        ";

        break;

    case "agency":

        $sql = "

        SELECT
            agency_id AS id,
            agency_name AS name,
            address,
            image,
            status,
            'Lữ hành' AS member_type,
            '🚌' AS icon,
            'agency' AS table_type
        FROM travel_agencies
        ORDER BY agency_id DESC
        LIMIT $start,$limit

        ";

        break;
    default:

        $sql = "
        SELECT
            hotel_id AS id,
            hotel_name AS name,
            address,
            image,
            status,
            hotel_type AS member_type,

            CASE
                WHEN hotel_type='Homestay' THEN '🏡'
                WHEN hotel_type='Village' THEN '🌿'
                ELSE '🏨'
            END AS icon,

            'hotel' AS table_type
        FROM hotels

        UNION ALL

        SELECT
            restaurant_id,
            restaurant_name,
            address,
            image,
            status,
            'Nhà hàng',
            '🍽',
            'restaurant'
        FROM restaurants

        UNION ALL

        SELECT
            attraction_id,
            attraction_name,
            address,
            image,
            status,
            'Khu vui chơi',
            '🎡',
            'attraction'
        FROM attractions

        UNION ALL

        SELECT
            agency_id,
            agency_name,
            address,
            image,
            status,
            'Lữ hành',
            '🚌',
            'agency'
        FROM travel_agencies
        LIMIT $start,$limit
        ";

        break;
}

$result = mysqli_query($conn, $sql);

?>

<?php include '../../header/header.php'; ?>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f5f7fb;
    }

    .member-container {
        width: 90%;
        max-width: 1300px;
        margin: 35px auto 60px;
    }

    /*TITLE*/
    .page-title {
        text-align: center;
        font-size: 38px;
        color: #17a2b8;
        font-weight: 700;
        margin-bottom: 30px;
    }

    /*FILTER*/
    .filter-box {
        background: #fff;
        border-radius: 15px;
        padding: 15px;
        margin-bottom: 30px;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
    }

    .filter-btn {
        text-decoration: none;
        color: #555;
        background: #f3f5f9;
        padding: 10px 18px;
        border-radius: 30px;
        font-size: 15px;
        font-weight: 600;
        transition: .3s;
    }

    .filter-btn:hover {
        background: #17a2b8;
        color: #fff;
    }

    .filter-btn.active {
        background: #17a2b8;
        color: #fff;
    }

    /*GRID*/
    .member-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        align-items: start;
    }

    /*CARD*/
    .member-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
        transition: .3s;
    }

    .member-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
    }

    /*IMAGE*/
    .member-image {
        width: 100%;
        height: 180px;
        overflow: hidden;
        background: #eee;
    }

    .member-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .35s;
    }

    .member-card:hover img {
        transform: scale(1.06);
    }

    /*BODY*/
    .member-body {
        padding: 16px;
    }

    .member-type {
        display: inline-block;
        background: #17a2b8;
        color: #fff;
        padding: 6px 13px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 12px;
    }

    .member-name {
        font-size: 21px;
        color: #222;
        font-weight: 700;
        line-height: 1.35;
        margin-bottom: 12px;
    }

    .member-address {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
        min-height: 45px;
    }

    /*STATUS*/
    .status {
        display: inline-block;
        margin-top: 14px;
        padding: 6px 14px;
        border-radius: 25px;
        color: #fff;
        font-size: 13px;
        font-weight: bold;
    }

    .active {
        background: #28a745;
    }

    .stop {
        background: #dc3545;
    }

    /*BUTTON*/
    .btn-view {
        display: block;
        width: 100%;
        margin-top: 18px;
        text-align: center;
        text-decoration: none;
        background: #17a2b8;
        color: #fff;
        padding: 11px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: bold;
        transition: .3s;
    }

    .btn-view:hover {
        background: #138496;
    }

    /*FOOT BUTTON*/
    .footer-buttons {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 45px;
    }

    .footer-buttons a {
        text-decoration: none;
        color: #fff;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: bold;
        transition: .3s;
    }

    .footer-buttons a:hover {
        transform: translateY(-3px);
    }

    .home {
        background: #0d6efd;
    }

    .business {
        background: #fd7e14;
    }

    .dashboard {
        background: #28a745;
    }

    /*EMPTY*/
    .empty {
        background: #fff;
        padding: 70px;
        border-radius: 15px;
        text-align: center;
        color: #666;
        font-size: 22px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
    }

    /*RESPONSIVE*/
    @media(max-width:1100px) {
        .member-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media(max-width:768px) {

        .member-container {
            width: 94%;
        }

        .member-grid {
            grid-template-columns: 1fr;
        }

        .page-title {
            font-size: 30px;
        }

        .member-name {
            font-size: 19px;
        }

        .filter-box {
            justify-content: flex-start;
        }
    }

    .goog-te-banner-frame.skiptranslate {
        display: none !important;
    }

    .skiptranslate {
        display: none !important;
    }

    body {
        top: 0 !important;
    }

    /*PAGINATION=*/
    .pagination{
    margin:50px 0;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.pagination a{
    text-decoration:none;
    padding:10px 16px;
    background:#fff;
    color:#17a2b8;
    border:1px solid #17a2b8;
    border-radius:8px;
    font-weight:600;
    transition:.3s;
}

.pagination a:hover{
    background:#17a2b8;
    color:#fff;
}

.pagination a.active{
    background:#17a2b8;
    color:#fff;
}
</style>

</head>

<body>
    <div class="member-container">
        <h1 class="page-title">
            👥 Danh sách Hội viên
        </h1>

        <!--BỘ LỌC-->
        <div class="filter-box">

            <a
                href="?type=all"
                class="filter-btn <?= ($type == "all") ? "active" : "" ?>">
                Tất cả (<?= $totalMember ?>)
            </a>

            <a
                href="?type=hotel"
                class="filter-btn <?= ($type == "hotel") ? "active" : "" ?>">
                🏨 Khách sạn (<?= $totalHotel ?>)
            </a>

            <a
                href="?type=restaurant"
                class="filter-btn <?= ($type == "restaurant") ? "active" : "" ?>">
                🍽 Nhà hàng (<?= $totalRestaurant ?>)
            </a>

            <a
                href="?type=attraction"
                class="filter-btn <?= ($type == "attraction") ? "active" : "" ?>">
                🎡 Khu vui chơi (<?= $totalAttraction ?>)
            </a>

            <a
                href="?type=agency"
                class="filter-btn <?= ($type == "agency") ? "active" : "" ?>">
                🚌 Lữ hành (<?= $totalAgency ?>)
            </a>
        </div>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <div class="member-grid">
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <?php
                    $image = "../../assets/images/default.jpg";

                    if (!empty($row['image'])) {
                        if (file_exists("../../uploads/hotels/" . $row['image'])) {

                            $image = "../../uploads/hotels/" . $row['image'];
                        } elseif (file_exists("../../uploads/restaurants/" . $row['image'])) {

                            $image = "../../uploads/restaurants/" . $row['image'];
                        } elseif (file_exists("../../uploads/attractions/" . $row['image'])) {

                            $image = "../../uploads/attractions/" . $row['image'];
                        } elseif (file_exists("../../uploads/travel_agencies/" . $row['image'])) {

                            $image = "../../uploads/travel_agencies/" . $row['image'];
                        } elseif (file_exists("../../" . $row['image'])) {

                            $image = "../../" . $row['image'];
                        }
                    }

                    /*LINK XEM CHI TIẾT*/
                    switch ($row['table_type']) {
                        case "hotel":
                            $link = "hotels/view.php?id=" . $row['id'];
                            break;

                        case "restaurant":
                            $link = "restaurants/view.php?id=" . $row['id'];
                            break;

                        case "attraction":
                            $link = "attractions/view.php?id=" . $row['id'];
                            break;

                        case "agency":
                            $link = "travel_agencies/view.php?id=" . $row['id'];
                            break;

                        default:
                            $link = "#";
                    }

                    ?>

                    <div class="member-card">
                        <div class="member-image">
                            <img src="<?= $image ?>">
                        </div>

                        <div class="member-body">
                            <div class="member-type">

                                <?= $row['icon'] ?>
                                <?= $row['member_type'] ?>

                            </div>

                            <div class="member-name">
                                <?= htmlspecialchars($row['name']) ?>
                            </div>

                            <div class="member-address">
                                📍
                                <?= htmlspecialchars($row['address']) ?>
                            </div>

                            <?php if ($row['status'] == "Hoạt động") { ?>
                                <span class="status active">
                                    Hoạt động
                                </span>

                            <?php } else { ?>

                                <span class="status stop">
                                    Tạm ngưng
                                </span>

                            <?php } ?>

                            <a
                                href="<?= $link ?>"
                                class="btn-view">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty">
                Chưa có hội viên nào.
            </div>
        <?php } ?>
<?php if ($totalPages > 1) { ?>

    <div class="pagination">

        <!-- Trang trước -->
        <?php if ($page > 1) { ?>
            <a href="?type=<?= $type ?>&page=<?= $page - 1 ?>">
                ← Trang trước
            </a>
        <?php } ?>

        <!-- Danh sách số trang -->
        <?php for ($i = 1; $i <= $totalPages; $i++) { ?>

            <a
                href="?type=<?= $type ?>&page=<?= $i ?>"
                class="<?= ($page == $i) ? 'active' : '' ?>">

                <?= $i ?>

            </a>

        <?php } ?>

        <!-- Trang sau -->
        <?php if ($page < $totalPages) { ?>
            <a href="?type=<?= $type ?>&page=<?= $page + 1 ?>">
                Trang sau →
            </a>
        <?php } ?>

    </div>

<?php } ?>

        <div class="footer-buttons">
            <a
                href="../../index.php"
                class="home">
                🏠 Trang chủ
            </a>

            <?php if ($role == "member") { ?>
                <a
                    href="my_business.php"
                    class="business">
                    🏢 Quản lý doanh nghiệp của tôi
                </a>

            <?php } ?>

            <?php if ($role == "admin") { ?>
                <a
                    href="../dashboard.php"
                    class="dashboard">
                    📊 Dashboard
                </a>
            <?php } ?>
        </div>

    </div>
    <?php include '../../header/footer.php'; ?>
    <?php include '../../uploads/translate.php'; ?>