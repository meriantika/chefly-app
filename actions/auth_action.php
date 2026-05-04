<?php
include "../config/database.php";

$email = $_POST['email'];
$password = $_POST['password'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Email tidak valid");
}

$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    die("Email atau password salah");
}

session_start();
$_SESSION['user_id'] = $user['id'];

header("Location: ../pages/dashboard.php");
?>