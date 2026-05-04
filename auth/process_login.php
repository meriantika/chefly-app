<?php
session_start();
include '../config/db.php';

$email = $_POST['email'];
$password = $_POST['password'];

// validasi kosong
if (empty($email) || empty($password)) {
    header("Location: ../pages/login.php?error=empty");
    exit;
}

// validasi email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../pages/login.php?error=email");
    exit;
}

// cek user
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    header("Location: ../pages/login.php?error=email");
    exit;
}

/* 🔐 CEK PASSWORD DULU (INI YANG KAMU SALAHIN SEBELUMNYA) */
if (!password_verify($password, $user['password'])) {
    header("Location: ../pages/login.php?error=password");
    exit;
}

/* 🔥 BARU CEK VERIFIKASI */
if ($user['is_verified'] == 0) {
    header("Location: ../pages/login.php?error=not_verified");
    exit;
}

// sukses login
$_SESSION['user'] = $user['name'];

header("Location: ../pages/categories.php");
exit;