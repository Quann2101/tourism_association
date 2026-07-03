<?php

include '../../config/database.php';

$totalMembers =
    mysqli_num_rows(
        mysqli_query(
            $conn,
            "SELECT * FROM members"
        )
    );

$totalEvents =
    mysqli_num_rows(
        mysqli_query(
            $conn,
            "SELECT * FROM events"
        )
    );

$totalNews =
    mysqli_num_rows(
        mysqli_query(
            $conn,
            "SELECT * FROM news"
        )
    );

$totalRevenue =
    mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT SUM(amount) total
         FROM payments
         WHERE status='Đã thanh toán'"
        )
    );

?>

<h2>Báo cáo thống kê</h2>

<p>Tổng hội viên:
    <b><?= $totalMembers ?></b>
</p>

<p>Tổng sự kiện:
    <b><?= $totalEvents ?></b>
</p>

<p>Tổng tin tức:
    <b><?= $totalNews ?></b>
</p>

<p>Tổng doanh thu:
    <b><?= number_format($totalRevenue['total']) ?> VNĐ</b>
</p>