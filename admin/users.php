<?php
session_start();
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../index.php");
    exit();
}

require_once __DIR__ . '/../config/database.php';

$result = mysqli_query(
    $conn,
    "SELECT * FROM users
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #007bff;
            color: white;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .btn {
            padding: 8px 12px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-member {
            background: #28a745;
        }

        .btn-user {
            background: #dc3545;
        }

        .btn-back {
            background: #007bff;
            padding: 10px 15px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <a href="dashboard.php" class="btn-back">
        ← Quay lại Dashboard
    </a>
    <h2>Quản lý người dùng</h2>
    <table>

        <tr>
            <th>ID</th>
            <th>Tài khoản</th>
            <th>Email</th>
            <th>Vai trò</th>
            <th>Thao tác</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= strtoupper($row['role']) ?></td>

                <td>
                    <?php if ($row['role'] == 'user'): ?>
                        <a
                            href="?member=<?= $row['id'] ?>"
                            class="btn btn-member">
                            Duyệt hội viên
                        </a>

                    <?php elseif ($row['role'] == 'member'): ?>

                        <a
                            href="?user=<?= $row['id'] ?>"
                            class="btn btn-user">
                            Hủy hội viên
                        </a>

                    <?php else: ?>
                        ADMIN
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>