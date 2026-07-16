<?php
session_start();
require_once "../../../../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location:../../../../login/login.php");
exit();
}

$user_id=(int)$_SESSION['user_id'];

if(!isset($_GET['ids'])||trim($_GET['ids'])==""){
die("Không có dữ liệu.");
}

$ids=array_map("intval",explode(",",$_GET['ids']));
$idList=implode(",",$ids);

$sql="
DELETE tt
FROM travel_tours tt
INNER JOIN travel_agencies ta
ON tt.agency_id=ta.agency_id
WHERE ta.user_id='$user_id'
AND tt.tour_id IN($idList)
";

mysqli_query($conn,$sql);

echo "
<script>
alert('Đã xóa tour thành công');
location.href='index.php';
</script>
";
exit();
?>