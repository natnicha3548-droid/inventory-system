<?php
session_start();
include('../config/db.php');

$user = $_POST['username'];
$pass = md5($_POST['password']);

$res = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");

if ($res->num_rows > 0) {
    $_SESSION['user'] = $user;
    header("Location: ../index.php");
} else {
    echo "เข้าสู่ระบบไม่สำเร็จ";
}
