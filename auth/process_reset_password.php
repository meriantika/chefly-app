<?php
include '../config/db.php';

$email = $_POST['email'];
$new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// ❌ JANGAN SENTUH is_verified
mysqli_query($conn, "
    UPDATE users 
    SET password='$new_password'
    WHERE email='$email'
");

header("Location: ../pages/reset_success.php?email=$email");
exit;
?>