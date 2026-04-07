<?php
include('../config/db.php');

$id = $_POST['product_id'];
$q = $_POST['quantity'];

if ($_POST['type'] == "IN") {
    $conn->query("UPDATE products SET stock_quantity=stock_quantity+$q WHERE id=$id");
} else {
    $conn->query("UPDATE products SET stock_quantity=stock_quantity-$q WHERE id=$id");
}

header("Location:index.php");
