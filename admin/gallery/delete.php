<?php

require_once '../../config/database.php';

$id=$_GET['id'];

mysqli_query(
$conn,
"DELETE FROM gallery
WHERE gallery_id='$id'"
);

header("Location:index.php");

?>