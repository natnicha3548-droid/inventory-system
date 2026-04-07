<?php
include('../config/db.php');

$conn->query("INSERT INTO products(name,category_id,sku,price,stock_quantity,min_stock)
VALUES(
'$_POST[name]',
'$_POST[category_id]',
'$_POST[sku]',
'$_POST[price]',
'$_POST[stock_quantity]',
'$_POST[min_stock]'
)");

header("Location:index.php");
