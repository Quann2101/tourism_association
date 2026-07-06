<?php
session_start();

require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$keyword = "";

if (isset($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    AND (
        attraction_name LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
        OR attraction_type LIKE '%$keyword%'
    )
    ";
} else {

    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    ";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Khu vui chơi của tôi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI';
        }

        body {
            display: flex;
            background: #eef2f7;
            font-family: 'Segoe UI';
            margin: 0;
        }

        .sidebar {
            width: 260px;
            background: #dce8f6;
            padding: 30px;
            min-height: 100vh;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            padding: 18px;
            margin-bottom: 15px;
            background: white;
            border-radius: 18px;
            text-decoration: none;
            color: #333;
            text-align: center;
            font-weight: bold;
            transition: .3s;
        }

        .sidebar a:hover {
            background: #17a2b8;
            color: white;
        }

        .main {
            flex: 1;
            padding: 30px;
        }

        .top-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
        }

        .search-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-group input {
            padding: 14px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .btn {
            padding: 14px 20px;
            border-radius: 10px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .btn-search {
            background: #17a2b8;
            border: none;
        }

        .btn-add {
            background: #28a745;
        }

        .btn-back {
            background: #6c757d;
        }

        .table-box {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #17a2b8;
            color: white;
            padding: 18px;
        }

        td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        img {
            width: 140px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn-view {
            padding: 10px 15px;
            background: #0d6efd;
            border-radius: 10px;
            text-decoration: none;
            color: white;
        }
    </style>

<body>
    <div class="sidebar">
        <div class="logo">
            Hội viên
        </div>

        <a href="../index.php">
            🏠 Trang chủ
        </a>

        <?php
        $first = mysqli_fetch_assoc(
            mysqli_query(
                $conn,
                "SELECT attraction_id
            FROM attractions
            WHERE user_id='$user_id'
            LIMIT 1"
            )
        );

        $first_id = $first['attraction_id'] ?? 0;
        ?>

        <a href="edit.php?id=<?= $first_id ?>">
            📝 Cập nhập thông tin
        </a>

        <a href="view.php?id=<?= $first_id ?>">
            🎡 Thông tin sản phẩm
        </a>

        <a href="/tourism_association/login/logout.php">
            🚪 Đăng xuất
        </a>

    </div>

    <div class="main">
        <div class="top-box">
            <form method="GET">
                <div class="search-group">
                    <input
                        type="text"
                        name="keyword"
                        placeholder="Tìm khu vui chơi..."
                        value="<?= htmlspecialchars($keyword) ?>">

                    <button
                        class="btn btn-search"
                        type="submit">
                        Tìm kiếm
                    </button>

                    <a
                        href="add.php"
                        class="btn btn-add">
                        + Thêm
                    </a>

                    <a
                        href="#"
                        id="btnEdit"
                        class="btn"
                        style="background:#ffc107;color:black;">
                        Sửa
                    </a>

                    <a
                        href="#"
                        id="btnDelete"
                        class="btn"
                        style="background:#dc3545;">
                        Xóa
                    </a>

                    <a
                        href="my_attraction.php"
                        class="btn btn-back">
                        Làm mới
                    </a>
                </div>
            </form>
        </div>

        <div class="table-box">
            <table>
                <tr>
                    <th>
                        <input type="checkbox" id="checkAll">
                    </th>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Ảnh</th>
                    <th>Địa chỉ</th>
                    <th>Giá</th>
                    <th>Xem</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>
                            <input
                                type="checkbox"
                                class="item"
                                value="<?= $row['attraction_id'] ?>">
                        </td>
                        <td>
                            <?= $row['attraction_id'] ?>
                        </td>

                        <td>
                            <a
                                href="view.php?id=<?= $row['attraction_id'] ?>">
                                <?= htmlspecialchars($row['attraction_name']) ?>
                            </a>
                        </td>

                        <td>
                            <?php
                            if (!empty($row['image']) && file_exists("../../../uploads/attractions/" . $row['image'])) {
                                $image = "../../../uploads/attractions/" . $row['image'];
                            } else {
                                $image = "../../../assets/images/attractions/default.jpg";
                            }
                            ?>

                            <img src="<?= $image ?>" width="140" height="90" style="object-fit:cover;border-radius:10px;">
                        </td>


                        <td>
                            <?= htmlspecialchars($row['address']) ?>
                        </td>

                        <td>
                            <?= number_format($row['adult_ticket']) ?>VNĐ
                        </td>

                        <td>
                            <a
                                class="btn-view"
                                href="view.php?id=<?= $row['attraction_id'] ?>">
                                Xem chi tiết
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <script>
        document.getElementById("checkAll").addEventListener("change", function() {

            let checked = this.checked;

            document.querySelectorAll(".item").forEach(function(item) {

                item.checked = checked;

            });

        });

        document.getElementById("btnEdit").onclick = function() {

            let checked = document.querySelectorAll(".item:checked");

            if (checked.length == 0) {

                alert("Vui lòng chọn 1 khu vui chơi để sửa.");

                return;

            }

            if (checked.length > 1) {

                alert("Chỉ được chọn 1 khu vui chơi để sửa.");

                return;

            }

            location.href = "edit.php?id=" + checked[0].value;

        };

        document.getElementById("btnDelete").onclick = function() {

            let checked = document.querySelectorAll(".item:checked");

            if (checked.length == 0) {

                alert("Vui lòng chọn khu vui chơi cần xóa.");

                return;

            }

            if (!confirm("Bạn có chắc muốn xóa " + checked.length + " khu vui chơi?")) {

                return;

            }

            let ids = [];

            checked.forEach(function(item) {

                ids.push(item.value);

            });

            location.href = "delete.php?ids=" + ids.join(",");

        };
    </script>
    <?php include '../../../uploads/translate.php'; ?>
</body>
</head>

</html>