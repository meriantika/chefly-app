<?php
session_start();
include '../config/db.php';

$cuisine = $_POST['cuisine'] ?? '';

$user = $_SESSION['user'] ?? '';

if ($user == '') {
    header("Location: ../pages/login.php");
    exit;
}

// simpan ke database
mysqli_query($conn, "
    UPDATE users 
    SET favorite_cuisine='$cuisine'
    WHERE name='$user'
");

header("Location: ../pages/main.php");
exit;