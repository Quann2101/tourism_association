<?php

session_start();

include '../../config/database.php';

$id = $_GET['id'];

$sql = "SELECT * FROM members
        WHERE member_id = '$id'";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $company_name = $_POST['company_name'];
    $representative = $_POST['representative'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $status = $_POST['status'];

    $update = "UPDATE members SET

        company_name='$company_name',
        representative='$representative',
        phone='$phone',
        email='$email',
        address='$address',
        status='$status'

        WHERE member_id='$id'
    ";

    mysqli_query($conn, $update);

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Sửa hội viên</title>
</head>

<body>

    <h2>Sửa hội viên</h2>

    <form method="POST">

        Tên đơn vị:

        <br>

        <input
            type="text"
            name="company_name"
            value="<?php echo $row['company_name']; ?>">

        <br><br>

        Người đại diện:

        <br>

        <input
            type="text"
            name="representative"
            value="<?php echo $row['representative']; ?>">

        <br><br>

        Điện thoại:

        <br>

        <input
            type="text"
            name="phone"
            value="<?php echo $row['phone']; ?>">

        <br><br>

        Email:

        <br>

        <input
            type="email"
            name="email"
            value="<?php echo $row['email']; ?>">

        <br><br>

        Địa chỉ:

        <br>

        <textarea
            name="address"><?php echo $row['address']; ?></textarea>

        <br><br>

        Trạng thái:

        <br>

        <input
            type="text"
            name="status"
            value="<?php echo $row['status']; ?>">

        <br><br>

        <button name="update">
            Cập nhật
        </button>

    </form>
    <?php include '../../uploads/translate.php'; ?>
</body>

</html>