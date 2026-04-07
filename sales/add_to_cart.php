<?php
session_start();
include('../config/db.php');

$id = $_POST['product_id'];
$q = $_POST['quantity'];

$p = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

$item = [
    "id" => $id,
    "name" => $p['name'],
    "price" => $p['price'],
    "qty" => $q
];

$_SESSION['cart'][] = $item;

header("Location: index.php");
