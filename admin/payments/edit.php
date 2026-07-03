<?php

include '../../config/database.php';

$id = $_GET['id'];

$payment =
mysqli_query(
    $conn,
    "SELECT * FROM payments
     WHERE payment_id='$id'"
);

$row =
mysqli_fetch_assoc($payment);

$members =
mysqli_query(
    $conn,
    "SELECT * FROM members"
);

if(isset($_POST['update'])){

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

        "UPDATE payments SET

        member_id='$member_id',
        amount='$amount',
        payment_date='$payment_date',
        status='$status'

        WHERE payment_id='$id'"
    );

    header("Location:index.php");
}
?>

<form method="POST">

<select name="member_id">

<?php while($m =
mysqli_fetch_assoc($members)){ ?>

<option
value="<?= $m['member_id'] ?>"

<?= ($m['member_id']
== $row['member_id'])
? 'selected'
: '' ?>>

<?= $m['company_name'] ?>

</option>

<?php } ?>

</select>

<br><br>

<input
type="number"
name="amount"
value="<?= $row['amount'] ?>">

<br><br>

<input
type="date"
name="payment_date"
value="<?= $row['payment_date'] ?>">

<br><br>

<input
type="text"
name="status"
value="<?= $row['status'] ?>">

<br><br>

<button name="update">
Cập nhật
</button>

</form>