<?php
include '../config/db.php';

$email = $_GET['email'];

$otp = rand(100000, 999999);
$expired = date("Y-m-d H:i:s", strtotime("+5 minutes"));

mysqli_query($conn, "
    UPDATE users 
    SET otp_code='$otp', otp_expired='$expired'
    WHERE email='$email'
");

header("Location: ../pages/verify.php?email=$email");
exit;