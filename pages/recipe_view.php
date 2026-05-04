<?php
session_start();
include '../config/db.php';

$id = $_GET['id'] ?? 0;
$user = $_SESSION['user'] ?? 'Guest';

/* VALIDASI */
if (!is_numeric($id) || $id <= 0) {
    echo "<h3 style='padding:20px;'>ID tidak valid 😅</h3>";
    exit;
}

/* AMBIL DATA */
$recipe = mysqli_query($conn, "SELECT * FROM recipes WHERE id='$id'");
$data = mysqli_fetch_assoc($recipe);

if (!$data) {
    echo "<h3 style='padding:20px;'>Recipe tidak ditemukan 😢</h3>";
    exit;
}

/* 🔥 CEK FAVORITE */
$cekFav = mysqli_query($conn, "
    SELECT * FROM favorites 
    WHERE recipe_id='$id' AND user_name='$user'
");
$isFav = mysqli_num_rows($cekFav) > 0;

/* REKOMENDASI */
$rekom = mysqli_query($conn, "
    SELECT * FROM recipes 
    WHERE id != '$id' 
    ORDER BY RAND() 
    LIMIT 2
");

/* FORMAT */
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
<title><?= htmlspecialchars($data['name']) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #eaeaea;
    display: flex;
    justify-content: center;
}

.container {
    width: 100%;
    max-width: 400px;
    background: white;
    min-height: 100vh;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}

.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 15px;
    font-size: 16px;
    font-weight: bold;
}

.topbar a {
    text-decoration: none;
    color: #333;
}

.topbar-title {
    flex: 1;
    text-align: center;
}

/* HERO */
.hero {
    position: relative;
}

.hero img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.hero::after {
    content: "";
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 60%;
    background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
}

.hero-text {
    position: absolute;
    bottom: 15px;
    left: 15px;
    color: white;
    z-index: 2;
}

.hero-text h2 {
    margin: 5px 0 0;
    font-size: 22px;
}

/* CONTENT */
.content {
    padding: 15px;
}

/* AUTHOR */
.author {
    display: flex;
    gap: 10px;
    align-items: center;
    justify-content: space-between;
}

.author-left {
    display: flex;
    gap: 10px;
    align-items: center;
}

.author img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
}

/* DESC */
.desc {
    margin-top: 10px;
    color: #555;
    line-height: 1.5;
}

/* BUTTON DETAIL */
.btn-detail {
    margin-top: 15px;
    padding: 14px;
    width: 100%;
    border-radius: 30px;
    border: none;
    background: #ff7a45;
    color: white;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
}

/* REKOM */
.section-title {
    margin-top: 20px;
    font-weight: bold;
}

.recipe {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
    cursor: pointer;
}

.left {
    display: flex;
    gap: 10px;
}

.recipe img {
    width: 60px;
    height: 60px;
    border-radius: 10px;
}

.star {
    color: orange;
}
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="topbar">
        <a href="main.php">&lt; Back</a>
        <div class="topbar-title"><?= $data['name'] ?></div>
        <div style="width:40px;"></div>
    </div>

    <!-- HERO -->
    <div class="hero">
        <img src="<?= $data['image'] ?? '../assets/img/default.jpg' ?>">

        <div class="hero-text">
            <small><?= $data['level'] ?? 'Easy Cooking' ?></small>
            <h2><?= $data['name'] ?></h2>
        </div>
    </div>

    <div class="content">

        <!-- AUTHOR + FAVORITE -->
        <div class="author">
            <div class="author-left">
                <img src="../assets/img/user.jpg">
                <div>
                    <b>Chef Juno Buble</b><br>
                    <small>3 days ago</small>
                </div>
            </div>

            <div>
                <?php if($isFav): ?>
                    <span style="color:#ff7a45;">❤️ Saved</span>
                <?php else: ?>
                    <a href="../auth/add_favorite.php?id=<?= $id ?>" 
                       style="text-decoration:none; color:#ff7a45;">
                       ♡ Favorite
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- DESC -->
        <div class="desc">
            Make your own <?= strtolower($data['name']) ?> with a crispy base, 
            delicious topping and simple ingredients.  
            This recipe is easy and perfect for beginners.
        </div>

        <!-- 🔥 BUTTON DETAIL -->
        <button class="btn-detail" onclick="goDetail(<?= $id ?>)">
            View Full Recipe
        </button>

        <!-- REKOM -->
        <div class="section-title">Recommended Recipes</div>

        <?php while($r = mysqli_fetch_assoc($rekom)): ?>
            <div class="recipe" onclick="goDetail(<?= $r['id'] ?>)">
                <div class="left">
                    <img src="<?= $r['image'] ?? '../assets/img/default.jpg' ?>">
                    <div>
                        <b><?= $r['name'] ?></b><br>

                        <?php for($i=1;$i<=5;$i++): ?>
                            <span class="star"><?= $i <= ($r['rating'] ?? 4) ? '★' : '☆' ?></span>
                        <?php endfor; ?>
                    </div>
                </div>

                <div>
                    <b><?= formatK($r['cooked'] ?? 0) ?></b><br>
                    Cooked
                </div>
            </div>
        <?php endwhile; ?>

    </div>

</div>

<script>
function goDetail(id){
    window.location.href = "recipe_detail.php?id=" + id;
}
</script>

</body>
</html>