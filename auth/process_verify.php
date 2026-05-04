<?php
include '../config/db.php';

$email = $_POST['email'];
$otp   = implode('', $_POST['otp']);

// ambil user
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user  = mysqli_fetch_assoc($query);

if (!$user) {
    header("Location: ../pages/verify.php?email=$email&error=invalid");
    exit;
}

// cek OTP
if ($user['otp_code'] != $otp) {
    header("Location: ../pages/verify.php?email=$email&error=invalid");
    exit;
}

// cek expired
if (strtotime($user['otp_expired']) < time()) {
    header("Location: ../pages/verify.php?email=$email&error=expired");
    exit;
}

// update jadi verified
mysqli_query($conn, "
    UPDATE users 
    SET is_verified=1, otp_code=NULL, otp_expired=NULL 
    WHERE email='$email'
");

// redirect sukses
header("Location: ../pages/verification_success.php?success=verified");
exit;