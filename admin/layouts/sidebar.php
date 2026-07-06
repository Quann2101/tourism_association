<div class="sidebar">

    <div class="logo">
        Hội viên
    </div>

    <a href="../index.php">
        🏠 Trang chủ
    </a>

    <?php

    $first = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT attraction_id
             FROM attractions
             WHERE user_id='$user_id'
             LIMIT 1"
        )
    );

    $first_id = $first['attraction_id'] ?? 0;

    ?>

    <a href="my_attraction.php">
        🎡 Khu vui chơi
    </a>

    <a href="edit.php?id=<?= $first_id ?>">
        📝 Cập nhật
    </a>

    <a href="view.php?id=<?= $first_id ?>&from=my">
        👁 Xem thông tin
    </a>

    <a href="/tourism_association/login/logout.php">
        🚪 Đăng xuất
    </a>

</div>