<?php

include '../../config/database.php';

$sql = "SELECT payments.*,
               members.company_name

        FROM payments

        LEFT JOIN members

        ON payments.member_id =
           members.member_id

        ORDER BY payment_id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Quản lý phí hội viên</title>
</head>
<body>

<h2>Danh sách thanh toán</h2>

<a href="../dashboard.php">
Dashboard
</a>

|

<a href="add.php">
Thêm thanh toán
</a>

<hr>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Hội viên</th>
<th>Số tiền</th>
<th>Ngày đóng</th>
<th>Trạng thái</th>
<th>Thao tác</th>

</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['payment_id'] ?></td>

<td><?= $row['company_name'] ?></td>

<td><?= number_format($row['amount']) ?></td>

<td><?= $row['payment_date'] ?></td>

<td><?= $row['status'] ?></td>

<td>

<a href="edit.php?id=<?= $row['payment_id'] ?>">
Sửa
</a>

|

<a href="delete.php?id=<?= $row['payment_id'] ?>">
Xóa
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>