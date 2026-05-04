<?php
session_start();
include '../config/db.php';

$recipe_id = $_POST['recipe_id'] ?? 0;
$rating = $_POST['rating'] ?? 0;
$comment = $_POST['comment'] ?? '';
$user_name = $_SESSION['user'] ?? 'Guest';

/* ========================= */
/* 🔥 VALIDASI */
/* ========================= */

// rating wajib
if ($rating == 0) {
    header("Location: ../pages/review.php?id=$recipe_id");
    exit;
}

// komentar wajib
if (trim($comment) == '') {
    header("Location: ../pages/review.php?id=$recipe_id&error=comment");
    exit;
}

/* ========================= */
/* SIMPAN KE DATABASE */
/* ========================= */
mysqli_query($conn, "
INSERT INTO reviews (recipe_id, user_name, rating, comment)
VALUES ('$recipe_id','$user_name','$rating','$comment')
");

/* ========================= */
/* 🔥 REDIRECT KE SUCCESS */
/* ========================= */
header("Location: ../pages/review_success.php?id=$recipe_id");
exit;