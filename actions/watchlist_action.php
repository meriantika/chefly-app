<?php
include "../config/database.php";
session_start();

$user_id = $_SESSION['user_id'];
$recipe_id = $_POST['recipe_id'];

$conn->query("
INSERT INTO watchlist (user_id, recipe_id)
VALUES ($user_id, $recipe_id)
");

echo "Added to watchlist";
?>