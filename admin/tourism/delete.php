<?php

require_once '../../config/database.php';

$id=$_GET['id'];

mysqli_query(
$conn,
"DELETE FROM tourism
WHERE tourism_id='$id'"
);

header("Location:index.php");

?>