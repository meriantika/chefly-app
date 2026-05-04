<?php
include '../config/db.php';

$isNewForm = isset($_POST['first_name']);

if (!$isNewForm) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // validasi kosong
    if (empty($name) || empty($email) || empty($password)) {
        header("Location: ../pages/register.php?error=empty");
        exit;
    }

    // validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../pages/register.php?error=email");
        exit;
    }

    // hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // simpan
    mysqli_query($conn, "INSERT INTO users (name,email,password) 
    VALUES ('$name','$email','$hashed')");

    header("Location: ../pages/login.php");
    exit;
}

$first = $_POST['first_name'] ?? '';
$last = $_POST['last_name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// kosong
if ($first == '' || $last == '' || $email == '' || $password == '' || $confirm == '') {
    header("Location: ../pages/register_form.php?error=empty");
    exit;
}

// email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../pages/register_form.php?error=email");
    exit;
}

// password pendek
if (strlen($password) < 6) {
    header("Location: ../pages/register_form.php?error=password");
    exit;
}

// password tidak sama
if ($password !== $confirm) {
    header("Location: ../pages/register_form.php?error=password");
    exit;
}

// gabung nama
$name = $first . ' ' . $last;

$check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($check) > 0) {
    header("Location: ../pages/register_form.php?error=exist");
    exit;
}


// hash
$hashed = password_hash($password, PASSWORD_DEFAULT);

// simpan user
mysqli_query($conn, "INSERT INTO users (name,email,password) 
VALUES ('$name','$email','$hashed')");

$otp = rand(100000, 999999);
$expired = date("Y-m-d H:i:s", strtotime("+5 minutes"));

mysqli_query($conn, "
    UPDATE users 
    SET otp_code='$otp', otp_expired='$expired'
    WHERE email='$email'
");

header("Location: ../pages/verify.php?email=$email");
exit;