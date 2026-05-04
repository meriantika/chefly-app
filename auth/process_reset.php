<?php
include '../config/db.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm'] ?? '';

// validasi kosong
if ($password == '' || $confirm == '') {
    header("Location: ../pages/reset_password.php?email=$email&error=empty");
    exit;
}

// minimal password
if (strlen($password) < 6) {
    header("Location: ../pages/reset_password.php?email=$email&error=length");
    exit;
}

// cek konfirmasi
if ($password !== $confirm) {
    header("Location: ../pages/reset_password.php?email=$email&error=match");
    exit;
}

// hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// update database
mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE email='$email'");

// redirect sukses
header("Location: ../pages/password_success.php?success=reset");
exit;