<?php
session_start();
$recipe_id = $_GET['id'] ?? 1;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Review</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: rgba(0,0,0,0.3);
}

/* MODAL STYLE */
.modal {
    position: fixed;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 400px;
    background: white;
    border-radius: 20px 20px 0 0;
    padding: 20px;
}

.title {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 20px;
}

/* STARS */
.stars {
    text-align: center;
    margin-bottom: 15px;
}

.stars span {
    font-size: 30px;
    color: #ccc;
    cursor: pointer;
}

.stars span.active {
    color: #ff7a45;
}

/* TEXTAREA */
textarea {
    width: 100%;
    height: 80px;
    border-radius: 15px;
    border: none;
    background: #f2f2f2;
    padding: 10px;
    margin-bottom: 15px;
}

/* BUTTON */
.btn {
    width: 100%;
    padding: 12px;
    border-radius: 25px;
    border: none;
    background: #ff7a45;
    color: white;
    font-weight: bold;
    margin-bottom: 10px;
}

.later {
    text-align: center;
    color: #888;
}
</style>
</head>

<body>

<div class="modal">

    <div class="title">Do you like this recipe video?</div>

    <form action="../auth/process_review.php" method="POST">

        <input type="hidden" name="recipe_id" value="<?= $recipe_id ?>">
        <input type="hidden" name="rating" id="rating">

        <!-- ⭐ STARS -->
        <div class="stars">
            <span onclick="setRating(1)">★</span>
            <span onclick="setRating(2)">★</span>
            <span onclick="setRating(3)">★</span>
            <span onclick="setRating(4)">★</span>
            <span onclick="setRating(5)">★</span>
        </div>

        <!-- COMMENT -->
        <textarea name="comment" placeholder="Type your review here..."></textarea>

        <button class="btn">Give Review</button>

    </form>

    <div class="later" onclick="closePage()">Maybe Later</div>

</div>

<script>
function setRating(num){
    document.getElementById("rating").value = num;

    let stars = document.querySelectorAll(".stars span");
    stars.forEach((s, i) => {
        s.classList.toggle("active", i < num);
    });
}

function closePage(){
    window.history.back();
}
</script>

</body>
</html>