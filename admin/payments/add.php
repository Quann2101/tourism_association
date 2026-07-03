<?php

include '../../config/database.php';

$members =
mysqli_query(
    $conn,
    "SELECT * FROM members"
);

if(isset($_POST['save'])){

    $member_id =
    $_POST['member_id'];

    $amount =
    $_POST['amount'];

    $payment_date =
    $_POST['payment_date'];

    $status =
    $_POST['status'];

    mysqli_query(
        $conn,

        "INSERT INTO payments
        (
            member_id,
            amount,
            payment_date,
            status
        )

        VALUES
        (
            '$member_id',
            '$amount',
            '$payment_date',
            '$status'
        )"
    );

    header("Location:index.php");
}
?>

<h2>Thêm thanh toán</h2>

<form method="POST">

Hội viên

<br>

<select name="member_id">

<?php while($m =
mysqli_fetch_assoc($members)){ ?>

<option
value="<?= $m['member_id'] ?>">

<?= $m['company_name'] ?>

</option>

<?php } ?>

</select>

<br><br>

Số tiền

<br>

<input
type="number"
name="amount">

<br><br>

Ngày đóng

<br>

<input
type="date"
name="payment_date">

<br><br>

Trạng thái

<br>

<select name="status">

<option value="Đã thanh toán">
Đã thanh toán
</option>

<option value="Chưa thanh toán">
Chưa thanh toán
</option>

</select>

<br><br>

<button name="save">
Lưu
</button>

</form>
