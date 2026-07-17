<?php
session_start();
require_once "../../../../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location:../../../../login/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

if (!isset($_GET['ids']) || trim($_GET['ids']) == "") {
    die("Không có dữ liệu.");
}

$ids = explode(",", $_GET['ids']);

$ids = array_map("intval", $ids);

$idList = implode(",", $ids);

$sql = "
DELETE t
FROM attraction_tickets t
INNER JOIN attractions a
ON t.attraction_id=a.attraction_id
WHERE t.ticket_id IN($idList)
AND a.user_id='$user_id'
";

mysqli_query($conn, $sql);

echo "<script>
alert('Xóa thành công!');
location.href='index.php';
</script>";

exit();
