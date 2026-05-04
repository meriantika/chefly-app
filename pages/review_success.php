<?php
$id = $_GET['id'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Success</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container {
    text-align: center;
    max-width: 300px;
}

/* ICON */
.icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: #ffe5dc;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
    font-size: 40px;
    color: #ff7a45;
}

/* TITLE */
.title {
    font-size: 20px;
    font-weight: bold;
    margin-top: 20px;
}

/* DESC */
.desc {
    font-size: 14px;
    color: #777;
    margin: 10px 0 20px;
}

/* BUTTON */
.btn {
    padding: 12px;
    width: 100%;
    border-radius: 25px;
    border: none;
    background: #ff7a45;
    color: white;
    font-weight: bold;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="container">

    <div class="icon">★</div>

    <div class="title">Review Succeed</div>

    <div class="desc">
        Thank you for review Chefly video,<br>
        Your review means a lot to us!<br>
        Happy cooking :
    </div>

    <!-- 🔥 FIX DI SINI -->
    <button class="btn" onclick="goDetail()">Continue</button>

</div>

<script>
function goDetail(){
    let id = <?= $id ?>;
    window.location.href = "recipe_detail.php?id=" + id;
}
</script>

</body>
</html>