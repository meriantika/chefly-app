<?php
session_start();
include '../config/db.php';

$user = $_SESSION['user'] ?? 'Guest';

/* 🔍 SEARCH */
$keyword = $_GET['q'] ?? '';

if ($keyword != '') {
    $query = mysqli_query($conn, "
        SELECT recipes.* 
        FROM favorites 
        JOIN recipes ON favorites.recipe_id = recipes.id
        WHERE favorites.user_name = '$user'
        AND recipes.name LIKE '%$keyword%'
    ");
} else {
    $query = mysqli_query($conn, "
        SELECT recipes.* 
        FROM favorites 
        JOIN recipes ON favorites.recipe_id = recipes.id
        WHERE favorites.user_name = '$user'
    ");
}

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
<title>Watchlist</title>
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

.header {
    padding: 20px 15px;
    font-size: 22px;
    font-weight: bold;
}

/* SEARCH */
.search-box {
    padding: 10px 15px;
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

/* LIST */
.recipe {
    display: flex;
    justify-content: space-between;
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
}

.left {
    display: flex;
    gap: 12px;
    cursor: pointer;
}

.recipe img {
    width: 70px;
    height: 70px;
    border-radius: 12px;
    object-fit: cover;
}

.recipe-info b {
    font-size: 14px;
}

.star {
    color: orange;
    font-size: 14px;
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

/* DELETE BUTTON */
.delete-btn {
    background: #ff6b57;
    color: white;
    padding: 12px;
    border-radius: 10px;
    cursor: pointer;
}

/* EMPTY */
.empty {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 60px;
    margin-bottom: 10px;
}

/* MODAL */
.modal {
    position: fixed;
    bottom: -100%;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 400px;
    background: white;
    border-radius: 20px 20px 0 0;
    padding: 20px;
    box-shadow: 0 -5px 20px rgba(0,0,0,0.2);
    transition: 0.3s;
    z-index: 9999;
}

.modal.show {
    bottom: 0;
}

.modal h3 {
    text-align: center;
}

.modal p {
    text-align: center;
    color: #777;
    font-size: 14px;
}

.modal .btn-cancel {
    background: #ff7a45;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 25px;
    margin-top: 10px;
}

.modal .btn-delete {
    background: none;
    border: none;
    color: #999;
    width: 100%;
    margin-top: 10px;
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

.nav-item {
    font-size: 22px;
    color: #999;
    cursor: pointer;
}

.nav-item.active {
    color: #ff7a45;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">Watchlist</div>

    <!-- SEARCH -->
    <div class="search-box">
        <form method="GET">
            <input 
                type="text"
                name="q"
                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                placeholder="Hi, search your fav recipes here..."
            >
        </form>
    </div>

    <?php if(mysqli_num_rows($query) > 0): ?>

        <?php while($r = mysqli_fetch_assoc($query)): ?>
            <div class="recipe">

                <!-- KLIK DETAIL -->
                <div class="left" onclick="goDetail(<?= $r['id'] ?>)">
                    <img src="<?= $r['image'] ?>">

                    <div class="recipe-info">
                        <b><?= $r['name'] ?></b><br>

                        <?php 
                        $rating = $r['rating'] ?? 5;
                        for($i=1;$i<=5;$i++): ?>
                            <span class="star"><?= $i <= $rating ? '★' : '☆' ?></span>
                        <?php endfor; ?>

                        <br><small><?= $r['level'] ?? 'Easy' ?></small>
                    </div>
                </div>

                <!-- DELETE -->
                <div class="delete-btn" onclick="openModal(<?= $r['id'] ?>)">
                    <i class="fa-solid fa-trash"></i>
                </div>

            </div>
        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">
            <div class="empty-icon">🍽️</div>
            <h3>Tidak ditemukan 😢</h3>
            <p>Coba kata lain</p>
        </div>

    <?php endif; ?>

</div>

<!-- MODAL -->
<div id="modalDelete" class="modal">
    <h3>Are you sure to delete this from your watchlist?</h3>
    <p>Once you delete this from watchlist you can't see this video in watching page, dont worry you can add more video again.</p>

    <button class="btn-cancel" onclick="closeModal()">No, Cancel</button>
    <button class="btn-delete" id="confirmDelete">Yes, Delete</button>
</div>

<!-- NAV -->
<div class="bottom-nav">
    <div class="nav-item" onclick="location.href='main.php'">
        <i class="fa-regular fa-house"></i>
    </div>

    <div class="nav-item" onclick="location.href='search.php'">
        <i class="fa-solid fa-magnifying-glass"></i>
    </div>

    <div class="nav-item active" onclick="location.href='favorite.php'">
        <i class="fa-solid fa-heart"></i>
    </div>

    <div class="nav-item">
        <i class="fa-regular fa-user"></i>
    </div>
</div>

<script>
function goDetail(id){
    window.location.href = "recipe_detail.php?id=" + id;
}

/* AUTO SEARCH */
let search = document.querySelector(".search-box input");

search.addEventListener("keyup", function(){
    this.form.submit();
});

/* MODAL DELETE */
let selectedId = null;

function openModal(id){
    selectedId = id;
    document.getElementById("modalDelete").classList.add("show");
}

function closeModal(){
    document.getElementById("modalDelete").classList.remove("show");
}

document.getElementById("confirmDelete").onclick = function(){
    if(selectedId){
        window.location.href = "../auth/delete_favorite.php?id=" + selectedId;
    }
}
</script>

</body>
</html>