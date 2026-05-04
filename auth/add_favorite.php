<?php
session_start();
include '../config/db.php';

$user = $_SESSION['user'] ?? 'Guest';
$recipe_id = $_GET['id'] ?? 0;

if (!$recipe_id) {
    header("Location: ../pages/main.php");
    exit;
}

/* CEK DUPLIKAT */
$cek = mysqli_query($conn, "
    SELECT * FROM favorites 
    WHERE recipe_id='$recipe_id' 
    AND user_name='$user'
");

if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "
        INSERT INTO favorites (user_name, recipe_id)
        VALUES ('$user', '$recipe_id')
    ");
}

/* BALIK KE DETAIL */
header("Location: ../pages/recipe_view.php?id=$recipe_id");
exit;