<?php
session_start();
require_once "../../../../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$keyword = "";

$sql = "
SELECT *
FROM travel_agencies
WHERE user_id='$user_id'
";

if (isset($_GET['keyword']) && trim($_GET['keyword']) != "") {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql = "
SELECT *
FROM travel_agencies
WHERE user_id='$user_id'
AND(
agency_name LIKE '%$keyword%'
OR representative LIKE '%$keyword%'
OR address LIKE '%$keyword%'
OR phone LIKE '%$keyword%'
)
";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý công ty lữ hành</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            width: 100%;
        }

        .top-box {
            background: #fff;
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .search-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-group input {
            flex: 1;
            height: 48px;
            padding: 0 18px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
        }

        .search-group input:focus {
            border-color: #0d6efd;
        }

        .btn {
            height: 48px;
            padding: 0 22px;
            border: none;
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .25s;
        }

        .btn:hover {
            opacity: .9;
        }

        .btn-search {
            background: #0d6efd;
        }

        .btn-refresh {
            background: #6c757d;
        }

        .table-box {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0d6efd;
            color: #fff;
            padding: 18px;
            font-size: 16px;
            font-weight: 600;
        }

        td {
            padding: 18px;
            border-bottom: 1px solid #eee;
            text-align: center;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        td img {
            width: 140px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }

        .company-name {
            font-size: 18px;
            font-weight: 700;
            color: #222;
            margin-bottom: 6px;
        }

        .company-name a {
            color: #222;
            text-decoration: none;
        }

        .company-name a:hover {
            color: #0d6efd;
        }

        .address {
            font-size: 14px;
            color: #777;
        }

        .status {
            display: inline-block;
            padding: 9px 18px;
            border-radius: 30px;
            background: #28a745;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            min-width: 110px;
        }

        .action-box {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-edit,
        .btn-view {
            width: 110px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-edit {
            background: #0d6efd;
        }

        .btn-edit:hover {
            background: #0b5ed7;
        }

        .btn-view {
            background: #198754;
        }

        .btn-view:hover {
            background: #157347;
        }

        .empty {
            padding: 40px;
            text-align: center;
            color: #888;
            font-size: 18px;
        }

        @media(max-width:1200px) {

            .search-group {
                flex-wrap: wrap;
            }

            .search-group input {
                width: 100%;
            }

            .action-box {
                flex-direction: column;
            }

            .btn-edit,
            .btn-view {
                width: 100%;
            }

        }
    </style>
</head>

<body>

    <div class="container">
        <div class="top-box">
            <form method="GET">
                <div class="search-group">

                    <input
                        type="text"
                        name="keyword"
                        placeholder="Tìm theo tên công ty, địa chỉ hoặc số điện thoại..."
                        value="<?= htmlspecialchars($keyword) ?>">

                    <button class="btn btn-search">
                        🔍 Tìm kiếm
                    </button>

                    <a
                        href="index.php"
                        class="btn btn-refresh">
                        ↻ Làm mới
                    </a>
                </div>
            </form>
        </div>

        <div class="table-box">
            <table>
                <tr>
                    <th width="80">ID</th>
                    <th width="170">Ảnh</th>
                    <th>Tên công ty</th>
                    <th>Loại hình</th>
                    <th>Người đại diện</th>
                    <th>Trạng thái</th>
                    <th width="220">Thao tác</th>
                </tr>

                <?php
                while ($row = mysqli_fetch_assoc($result)) {

                    $image = "../../../../assets/images/no-image.png";

                    if (!empty($row['image']) && file_exists("../../../../" . $row['image'])) {
                        $image = "../../../../" . $row['image'];
                    }
                ?>

                    <tr>
                        <td>
                            <?= $row['agency_id'] ?>
                        </td>

                        <td>
                            <img src="<?= $image ?>">
                        </td>

                        <td align="left">

                            <div class="company-name">
                                <?= htmlspecialchars($row['agency_name']) ?>
                            </div>

                            <div class="address">
                                <?= htmlspecialchars($row['address']) ?>
                            </div>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['business_type']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['representative']) ?>
                        </td>

                        <td>
                            <span class="status">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>

                        <td>
                            <a
                                class="btn-edit"
                                href="javascript:void(0)"
                                onclick="parent.openPage('manager/edit.php?id=<?= $row['agency_id'] ?>','📝 Cập nhật công ty lữ hành')">
                                📝 Cập nhật
                            </a>

                            <a
                                class="btn-view"
                                href="javascript:void(0)"
                                onclick="parent.openPage('/tourism_association/admin/members/travel_agencies/view.php?id=<?= $row['agency_id'] ?>','👁️ Thông tin công ty')">
                                👁 Xem
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    <script>
        function searchAgency() {
            document.forms[0].submit();
        }

        document.querySelector("input[name='keyword']").addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                searchAgency();
            }
        });
    </script>
</body>

</html>