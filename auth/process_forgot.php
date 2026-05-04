<?php
include '../config/db.php';

$email = $_POST['email'] ?? '';

// 🔥 BERSIHKAN INPUT
$email = trim($email);

// 🔥 VALIDASI KOSONG
if ($email == '') {
    header("Location: ../pages/forgot_password.php?error=empty");
    exit;
}

// 🔥 VALIDASI FORMAT EMAIL
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../pages/forgot_password.php?error=format");
    exit;
}

// 🔥 CEK USER (AMANIN DARI SQL INJECTION SEKALIAN)
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email=?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

// 🔥 KALO EMAIL TIDAK ADA
if (!$data) {
    header("Location: ../pages/forgot_password.php?error=not_found");
    exit;
}

// 🔥 KALO ADA → PINDAH KE RESET PASSWORD
header("Location: ../pages/reset_password.php?email=" . urlencode($email));
exit;
?>