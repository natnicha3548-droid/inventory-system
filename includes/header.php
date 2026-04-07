<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>ระบบจัดการคลังสินค้า</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #1e272e;
            color: white;
            position: fixed;
        }

        .sidebar a {
            color: #d2dae2;
            display: block;
            padding: 12px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #485460;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>

</head>

<body>

    <div class="sidebar">
        <h4 class="p-3">📦 ระบบคลังสินค้า</h4>

        <a href="/inventory-system">🏠 แดชบอร์ด</a>
        <a href="/inventory-system/products">📦 สินค้า</a>
        <a href="/inventory-system/stock">🔄 สต็อก</a>
        <a href="/inventory-system/sales">💰 ขายสินค้า</a>

        <hr>
        <a href="/inventory-system/auth/logout.php">🚪 ออกจากระบบ</a>
    </div>

    <div class="content">