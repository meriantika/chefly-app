<?php
include '../config/db.php';

$keyword = $_GET['q'] ?? '';
$keyword = trim($keyword);

/* QUERY */
if ($keyword != '') {
    $sql = "SELECT * FROM recipes WHERE name LIKE '%$keyword%'";
} else {
    $sql = "SELECT * FROM recipes LIMIT 5";
}

$result = mysqli_query($conn, $sql);

/* RECOMMENDATION */
$recommend = mysqli_query($conn, "
    SELECT name FROM recipes ORDER BY RAND() LIMIT 3
");

/* format K */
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
<title>Search</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
}

/* TITLE */
.search-header {
    padding: 20px 20px 5px;
}

.search-header h2 {
    margin: 0;
    font-size: 22px;
}

/* SEARCH */
.search-box {
    padding: 10px 20px;
}

.search-box input {
    width: 80%;
    padding: 12px 15px 12px 40px;
    border-radius: 25px;
    border: none;
    background: #f2f2f2 url('https://cdn-icons-png.flaticon.com/512/622/622669.png') no-repeat 12px center;
    background-size: 16px;
    font-size: 14px;
    outline: none;
}

/* 🔥 ACTIVE SEARCH */
.search-active {
    background: #ffe5dc !important;
    border: 2px solid #ff7a45;
}

/* SEARCH INFO */
.search-info {
    padding: 10px 20px;
    font-size: 14px;
}

/* LIVE RESULT */
#live-result {
    padding: 0 20px;
}

/* RECOMMEND */
.recommend {
    padding: 0 20px 15px;
}

.recommend-title {
    font-weight: bold;
}

.recommend-item {
    color: #666;
    cursor: pointer;
}

/* LIST */
.recipe {
    display: flex;
    justify-content: space-between;
    padding: 12px 20px;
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

/* EMPTY */
.empty {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}
</style>
</head>

<body>

<div class="container">

    <div class="search-header">
        <h2>Search</h2>
    </div>

    <!-- INPUT -->
    <div class="search-box">
        <form method="GET">
            <input 
                type="text" 
                name="q" 
                value="<?= htmlspecialchars($keyword) ?>"
                class="<?= $keyword ? 'search-active' : '' ?>"
                placeholder="Hi, search your fav recipes here..."
            >
        </form>
    </div>

    <!-- 🔥 SEARCH ACTIVE INFO -->
    <?php if($keyword != ''): ?>
        <div class="search-info">
            🔍 Hasil pencarian untuk 
            <b>"<?= htmlspecialchars($keyword) ?>"</b>
        </div>
    <?php endif; ?>

    <!-- LIVE RESULT -->
    <div id="live-result"></div>

    <!-- RECOMMEND -->
    <?php if($keyword == ''): ?>
        <div class="recommend">
            <div class="recommend-title">Recommendation</div>

            <?php while($rec = mysqli_fetch_assoc($recommend)): ?>
                <div class="recommend-item" onclick="quickSearch('<?= $rec['name'] ?>')">
                    <?= $rec['name'] ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    <!-- RESULT -->
    <?php if($keyword != '' && mysqli_num_rows($result) > 0): ?>
        
        <?php while($r = mysqli_fetch_assoc($result)): ?>
            
            <?php
            $name = $r['name'];

            // 🔥 highlight keyword
            if ($keyword != '') {
                $name = str_ireplace(
                    $keyword,
                    "<span style='color:#ff7a45;'>$keyword</span>",
                    $name
                );
            }
            ?>

            <div class="recipe" onclick="goDetail(<?= $r['id'] ?>)">
                <div class="left">
                    <img src="<?= $r['image'] ?>">
                    <div>
                        <b><?= $name ?></b><br>
                        <small><?= $r['level'] ?? 'Easy' ?></small>
                    </div>
                </div>
                <div>
                    <b><?= formatK($r['cooked'] ?? 0) ?></b><br>
                    Cooked
                </div>
            </div>

        <?php endwhile; ?>

    <?php elseif($keyword != ''): ?>

        <div class="empty">
            <h3>No results found</h3>
            <small>Try different keywords</small>
        </div>

    <?php endif; ?>

</div>

<script>
function goDetail(id){
    window.location.href = "recipe_view.php?id=" + id;
}

function quickSearch(name){
    window.location.href = "search.php?q=" + encodeURIComponent(name);
}

/* 🔥 AUTO SUBMIT (DELAY) */
let input = document.querySelector('input[name="q"]');
let timeout;

input.addEventListener('keyup', function(){
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        if(this.value.length > 1){
            this.form.submit();
        }
    }, 500);
});

/* LIVE SEARCH */
const resultBox = document.getElementById('live-result');

input.addEventListener('keyup', function(){

    let keyword = this.value;

    if(keyword.length === 0){
        resultBox.innerHTML = "";
        return;
    }

    fetch("search_live.php?q=" + encodeURIComponent(keyword))
        .then(res => res.json())
        .then(data => {

            if(data.length === 0){
                resultBox.innerHTML = "";
                return;
            }

            let html = "";

            data.forEach(item => {
                html += `
                    <div onclick="goDetail(${item.id})" 
                         style="padding:10px 0; border-bottom:1px solid #eee;">
                        ${item.name}
                    </div>
                `;
            });

            resultBox.innerHTML = html;
        });
});
</script>

</body>
</html>