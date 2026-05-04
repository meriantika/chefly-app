<?php
include "../config/database.php";
session_start();

$user_id = $_SESSION['user_id'];
$recipe_id = $_POST['recipe_id'];
$rating = $_POST['rating'];
$comment = $_POST['comment'];

$conn->query("
INSERT INTO reviews (user_id, recipe_id, rating, comment)
VALUES ($user_id, $recipe_id, $rating, '$comment')
");

header("Location: ../pages/review_success.php");
?>