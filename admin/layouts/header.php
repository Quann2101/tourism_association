<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? "Hệ thống quản lý" ?></title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            margin: 0;
            background: #eef2f7;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: #dce8f6;
            padding: 30px;
            overflow-y: auto;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 18px;
            margin-bottom: 15px;
            background: white;
            border-radius: 18px;
            text-decoration: none;
            color: #333;
            text-align: center;
            font-weight: bold;
            transition: .3s;
        }

        .sidebar a:hover {
            background: #17a2b8;
            color: white;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }
    </style>

</head>

<body>