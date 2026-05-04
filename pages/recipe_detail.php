<?php
session_start();
include '../config/db.php';

$recipe_id = $_GET['id'] ?? 0;
$user = $_SESSION['user'] ?? 'Guest';

/* 🔥 AMBIL DATA RESEP */
$recipeQuery = mysqli_query($conn, "
    SELECT * FROM recipes WHERE id='$recipe_id'
");

$recipe = mysqli_fetch_assoc($recipeQuery);

if (!$recipe) {
    echo "<h3 style='padding:20px;'>Recipe tidak ditemukan 😢</h3>";
    exit;
}

/* 🔥 CEK FAVORITE */
$cekFav = mysqli_query($conn, "
    SELECT * FROM favorites 
    WHERE recipe_id='$recipe_id' AND user_name='$user'
");
$isFav = mysqli_num_rows($cekFav) > 0;

/* 🔥 PAGINATION */
$limit = 3;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

/* REVIEW */
$reviews = mysqli_query($conn, "
    SELECT * FROM reviews 
    WHERE recipe_id='$recipe_id' 
    ORDER BY id DESC
    LIMIT $start, $limit
");

/* TOTAL */
$total_data = mysqli_query($conn, "
    SELECT COUNT(*) as total FROM reviews WHERE recipe_id='$recipe_id'
");
$total = mysqli_fetch_assoc($total_data)['total'];
$total_pages = ceil($total / $limit);

/* AVG */
$avg = mysqli_query($conn, "
    SELECT AVG(rating) as avg_rating FROM reviews WHERE recipe_id='$recipe_id'
");
$avg_rating = round(mysqli_fetch_assoc($avg)['avg_rating'] ?? 0);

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
<title><?= htmlspecialchars($recipe['name']) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body { font-family: Arial; background: #f5f5f5; margin: 0; }

.container {
    max-width: 400px;
    margin: auto;
    background: #fff;
    min-height: 100vh;
    border-radius: 20px;
    overflow: hidden;
}

.hero img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.content { padding: 20px; }

.title { font-size: 20px; font-weight: bold; }

.meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 10px 0;
    font-size: 14px;
}

.star { color: orange; }

.favorite {
    margin-left: auto;
    font-weight: 600;
}

.recipe-stats {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
    padding: 15px 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

.stat { flex: 1; text-align: center; }

.stat .label {
    font-size: 12px;
    color: #999;
}

.stat b {
    font-size: 16px;
    display: block;
}

.tabs {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.tab {
    flex: 1;
    padding: 8px;
    border-radius: 20px;
    border: none;
    background: #f0f0f0;
    cursor: pointer;
}

.tab.active {
    background: #ffe5dc;
    color: #ff7a45;
}

.tab-content { display: none; margin-top: 15px; }
.tab-content.active { display: block; }

.review {
    margin-top: 15px;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}

.btn {
    margin-top: 20px;
    padding: 14px;
    width: 100%;
    border-radius: 30px;
    border: none;
    background: #ff7a45;
    color: #fff;
    font-weight: bold;
    font-size: 16px;
}

.pagination {
    text-align: center;
    margin-top: 20px;
}

.page-btn {
    display: inline-block;
    margin: 3px;
    padding: 6px 10px;
    border-radius: 8px;
    background: #eee;
    color: #333;
    text-decoration: none;
    font-size: 13px;
}

.page-btn.active {
    background: #ff7a45;
    color: white;
}
</style>
</head>

<body>

<div class="container">

    <div class="hero">
        <img src="<?= $recipe['image'] ?>">
    </div>

    <div class="content">

        <div class="title"><?= $recipe['name'] ?></div>

        <div class="meta">
            <?php for($i=1;$i<=5;$i++): ?>
                <span class="star"><?= $i <= $avg_rating ? '★' : '☆' ?></span>
            <?php endfor; ?>

            <span>(<?= $total ?> reviews)</span>

            <div class="favorite">
                <?php if($isFav): ?>
                    <span style="color:#ff7a45;">❤️ Saved</span>
                <?php else: ?>
                    <a href="../auth/add_favorite.php?id=<?= $recipe_id ?>" 
                       style="text-decoration:none; color:#ff7a45;">
                       ♡ Favorite
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="recipe-stats">
            <div class="stat">
                <span class="label">Prep. Time</span>
                <b><?= $recipe['prep_time'] ?? '-' ?></b>
            </div>
            <div class="stat">
                <span class="label">Cook Time</span>
                <b><?= $recipe['cook_time'] ?? '-' ?></b>
            </div>
            <div class="stat">
                <span class="label">Cooked</span>
                <b><?= formatK($recipe['cooked'] ?? 0) ?></b>
            </div>
            <div class="stat">
                <span class="label">Level</span>
                <b><?= $recipe['level'] ?? '-' ?></b>
            </div>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="showTab('ingredients', this)">Ingredients</button>
            <button class="tab" onclick="showTab('directions', this)">Directions</button>
            <button class="tab" onclick="showTab('reviews', this)">Reviews</button>
        </div>

        <!-- 🔥 INGREDIENTS -->
        <div id="ingredients" class="tab-content active">
            <ul>
                <?php 
                if(!empty($recipe['ingredients'])){
                    $ingredients = preg_split("/\r\n|\n|\r/", $recipe['ingredients']);
                    foreach($ingredients as $ing){
                        echo "<li>🍽️ " . htmlspecialchars(trim($ing)) . "</li>";
                    }
                } else {
                    echo "<li>Tidak ada ingredients 😢</li>";
                }
                ?>
            </ul>
        </div>

        <!-- 🔥 DIRECTIONS -->
        <div id="directions" class="tab-content">
            <ol>
                <?php 
                if(!empty($recipe['directions'])){
                    $steps = preg_split("/\r\n|\n|\r/", $recipe['directions']);
                    foreach($steps as $step){
                        echo "<li>" . htmlspecialchars(trim($step)) . "</li>";
                    }
                } else {
                    echo "<li>Tidak ada directions 😢</li>";
                }
                ?>
            </ol>
        </div>

        <!-- REVIEW -->
        <div id="reviews" class="tab-content">
            <?php while($r = mysqli_fetch_assoc($reviews)): ?>
                <div class="review">
                    <b><?= $r['user_name'] ?></b><br>

                    <?php for($i=1;$i<=5;$i++): ?>
                        <?= $i <= $r['rating'] ? '⭐' : '☆' ?>
                    <?php endfor; ?>

                    <p><?= $r['comment'] ?></p>
                </div>
            <?php endwhile; ?>

            <div class="pagination">
                <?php for($i=1; $i <= $total_pages; $i++): ?>
                    <a href="?id=<?= $recipe_id ?>&page=<?= $i ?>" 
                       class="page-btn <?= $i == $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>

        <button class="btn" onclick="goReview(<?= $recipe_id ?>)">
            Reviews
        </button>

    </div>
</div>

<script>
function showTab(id, el) {
    document.querySelectorAll(".tab-content").forEach(t => t.classList.remove("active"));
    document.getElementById(id).classList.add("active");

    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
    el.classList.add("active");
}

function goReview(id){
    window.location.href = "review.php?id=" + id;
}
</script>

</body>
</html>