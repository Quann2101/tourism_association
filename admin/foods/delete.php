<?php

require_once '../../config/database.php';

$id=$_GET['id'];

mysqli_query(
$conn,
"DELETE FROM foods
WHERE food_id='$id'"
);

header("Location:index.php");

?>