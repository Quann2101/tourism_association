<?php

session_start();

include '../../config/database.php';

if (isset($_POST['save'])) {

    $company_name = $_POST['company_name'];
    $representative = $_POST['representative'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $join_date = $_POST['join_date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO members
    (
        company_name,
        representative,
        phone,
        email,
        address,
        join_date,
        status
    )

    VALUES

    (
        '$company_name',
        '$representative',
        '$phone',
        '$email',
        '$address',
        '$join_date',
        '$status'
    )";

    mysqli_query($conn, $sql);

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Thêm hội viên</title>
</head>

<body>

    <h2>Thêm hội viên</h2>

    <form method="POST">

        Tên đơn vị:

        <br>

        <input type="text"
            name="company_name"
            required>

        <br><br>

        Người đại diện:

        <br>

        <input type="text"
            name="representative">

        <br><br>

        Điện thoại:

        <br>

        <input type="text"
            name="phone">

        <br><br>

        Email:

        <br>

        <input type="email"
            name="email">

        <br><br>

        Địa chỉ:

        <br>

        <textarea
            name="address">
</textarea>

        <br><br>

        Ngày tham gia:

        <br>

        <input type="date"
            name="join_date">

        <br><br>

        Trạng thái:

        <br>

        <select name="status">

            <option value="Hoạt động">
                Hoạt động
            </option>

            <option value="Tạm ngưng">
                Tạm ngưng
            </option>

        </select>

        <br><br>

        <button name="save">
            Lưu
        </button>

    </form>
    <?php include '../../uploads/translate.php'; ?>
</body>

</html>