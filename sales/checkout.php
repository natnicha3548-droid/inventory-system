<?php
session_start();
include('../config/db.php');

$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}

$conn->query("INSERT INTO sales(total) VALUES($total)");
$sale_id = $conn->insert_id;

foreach ($_SESSION['cart'] as $item) {

    $conn->query("INSERT INTO sale_items(sale_id,product_id,quantity,price)
VALUES($sale_id,{$item['id']},{$item['qty']},{$item['price']})");

    $conn->query("UPDATE products 
SET stock_quantity = stock_quantity - {$item['qty']}
WHERE id={$item['id']}");
}

$_SESSION['cart'] = [];

header("Location: receipt.php?id=" . $sale_id);
