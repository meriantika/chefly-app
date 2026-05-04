<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start();
include '../config/db.php';

/* 🔍 AMBIL KEYWORD */
$keyword = $_GET['q'] ?? '';

/* 🔍 QUERY */
if ($keyword != '') {
    $query = "SELECT * FROM recipes WHERE name LIKE '%$keyword%'";
} else {
    $query = "SELECT * FROM recipes";
}

$result = mysqli_query($conn, $query);

/* FORMAT ANGKA */
function formatK($num){
    if(is_numeric($num) && $num >= 1000){
        return round($num/1000,1).' K';
    }
    return $num ?? 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Main Page</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f5f5f5;
}

.container {
    max-width: 400px;
    margin: auto;
    background: white;
    min-height: 100vh;
    border-radius: 20px;
    overflow: hidden;
    padding-bottom: 80px;
}

/* SEARCH */
.search-header {
    padding: 20px 15px 5px;
}

.search-header h2 {
    margin: 0;
    font-size: 22px;
}

.search-box {
    padding: 10px 15px 5px;
    position: relative;
}

.search-box input {
    width: 80%;
    padding: 14px 16px 14px 40px;
    border-radius: 30px;
    border: none;
    background: #f2f2f2 url('https://cdn-icons-png.flaticon.com/512/622/622669.png') no-repeat 12px center;
    background-size: 16px;
    font-size: 14px;
    outline: none;
}

/* HERO */
.hero {
    padding: 15px;
}

.hero img {
    width: 100%;
    border-radius: 15px;
}

/* TABS */
.tabs {
    display: flex;
    gap: 10px;
    padding: 0 15px 10px;
    overflow-x: auto;
}

.tab {
    padding: 8px 16px;
    border-radius: 20px;
    border: none;
    background: #f2f2f2;
    color: #999;
    cursor: pointer;
}

.tab.active {
    background: #ffe5dc;
    color: #ff7a45;
    font-weight: bold;
}

/* LIST */
.recipe {
    display: flex;
    justify-content: space-between;
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
}

.left {
    display: flex;
    gap: 12px;
}

.recipe img {
    width: 70px;
    height: 70px;
    border-radius: 12px;
    object-fit: cover;
}

.star {
    color: orange;
}

.cooked {
    text-align: right;
    font-size: 13px;
    color: #777;
}

.cooked b {
    font-size: 16px;
    color: black;
}

/* NAV */
.bottom-nav {
    position: fixed;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 400px;
    background: white;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: space-around;
    padding: 10px 0;
}
</style>
</head>

<body>

<div class="container">

    <div class="search-header">
        <h2>Search</h2>
    </div>

    <div class="search-box">
        <form method="GET">
            <input 
                type="text" 
                name="q" 
                value="<?= htmlspecialchars($keyword) ?>"
                placeholder="Hi, search your fav recipes here..."
            >
        </form>
    </div>

    <div class="hero">
        <img src="../assets/img/main.jpg">
    </div>

    <div class="tabs">
        <button class="tab active">Popular</button>
        <button class="tab">New Recipe</button>
        <button class="tab">Lunch</button>
        <button class="tab">Dinner</button>
        <button class="tab">Breakfast</button>
    </div>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($r = mysqli_fetch_assoc($result)): ?>

            <a href="recipe_view.php?id=<?= $r['id'] ?>" style="text-decoration:none; color:inherit;">
                <div class="recipe">

                    <div class="left">
                        <img src="<?= $r['image'] ?>">
                        <div>
                            <b><?= $r['name'] ?></b><br>

                            <?php 
                            $rating = $r['rating'] ?? 5;
                            for($i=1;$i<=5;$i++): ?>
                                <span class="star"><?= $i <= $rating ? '★' : '☆' ?></span>
                            <?php endfor; ?>

                            <br><small><?= $r['level'] ?? 'Easy' ?></small>
                        </div>
                    </div>

                    <div class="cooked">
                        <b><?= formatK($r['cooked'] ?? 0) ?></b><br>
                        Cooked
                    </div>

                </div>
            </a>

        <?php endwhile; ?>
    <?php else: ?>

        <div style="text-align:center; padding:40px;">
            <h3>No result found 😢</h3>
        </div>

    <?php endif; ?>

</div>

<div class="bottom-nav">
    <div onclick="location.href='main.php'">
        <i class="fa-regular fa-house"></i>
    </div>

    <div>
        <i class="fa-solid fa-magnifying-glass"></i>
    </div>

    <div onclick="location.href='favorite.php'">
        <i class="fa-regular fa-heart"></i>
    </div>

    <div>
        <i class="fa-regular fa-user"></i>
    </div>
</div>

</body>
</html>