<?php
include('../config/db.php');

$conn->query("UPDATE products SET 
name='$_POST[name]',
category_id='$_POST[category_id]',
price='$_POST[price]'
WHERE id=$_POST[id]");

header("Location:index.php");
