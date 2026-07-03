<?php

include '../../config/database.php';

$id = $_GET['id'];

$sql = "DELETE FROM members
        WHERE member_id='$id'";

mysqli_query($conn,$sql);

header("Location:index.php");