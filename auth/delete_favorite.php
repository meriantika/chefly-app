<?php
session_start();
include '../config/db.php';

$user = $_SESSION['user'] ?? 'Guest';
$id = $_GET['id'] ?? 0;

if ($id) {
    mysqli_query($conn, "
        DELETE FROM favorites 
        WHERE recipe_id='$id' 
        AND user_name='$user'
    ");
}

header("Location: ../pages/favorite.php");
exit;