<?php
session_start();
require_once '../../../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    (
        $_SESSION['role'] != 'admin' &&
        $_SESSION['role'] != 'member'
    )
) {
    header("Location:index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$action = $_GET['action'] ?? "list";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$keyword = "";

if (isset($_GET['keyword'])) {

    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);

    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    AND(
        attraction_name LIKE '%$keyword%'
        OR address LIKE '%$keyword%'
        OR attraction_type LIKE '%$keyword%'
    )";
} else {

    $sql = "
    SELECT *
    FROM attractions
    WHERE user_id='$user_id'
    ";
}

$result = mysqli_query($conn, $sql);

$title = "Khu vui chơi của tôi";

include "../../layouts/header.php";
include "../../layouts/sidebar.php";
?>

<div class="main">
    <style>
        .top-box {
            background: #fff;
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
            background: #fff;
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
            color: #fff;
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
            color: #fff;
        }
    </style>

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

                <a href="my_attraction.php?action=add" class="btn btn-add">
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

    <?php if ($action == "list") { ?>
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
                            <a href="my_attraction.php?action=view&id=<?= $row['attraction_id'] ?>">
                                <?= htmlspecialchars($row['attraction_name']) ?>
                            </a>
                        </td>

                        <td>
                            <?php
                            if (!empty($row['image'])) {

                                $image = "../../../uploads/attractions/" . $row['image'];

                                if (!file_exists($image)) {

                                    $image = "../../../" . $row['image'];
                                }
                            } else {

                                $image = "../../../assets/images/attractions/default.jpg";
                            }
                            ?>
                            <img src="<?= $image ?>">
                        </td>

                        <td>
                            <?= htmlspecialchars($row['address']) ?>
                        </td>

                        <td>
                            <?= number_format($row['adult_ticket']) ?> VNĐ
                        </td>

                        <td>

                            <a
                                class="btn-view"
                                href="my_attraction.php?action=view&id=<?= $row['attraction_id'] ?>">
                                Xem chi tiết
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } ?>

    <?php
    if ($action == "add") {

        include "add.php";
    } elseif ($action == "edit") {

        include "edit.php";
    } elseif ($action == "update") {

        include "update.php";
    } elseif ($action == "view") {

        include "view.php";
    }

    ?>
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
            location.href =
                "my_attraction.php?action=edit&id=" + checked[0].value;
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

    <?php include "../../layouts/footer.php"; ?>