<?php
include '../config/db.php';

$result = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cuisine</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
        }

        .mobile-container {
            max-width: 400px;
            margin: auto;
            background: white;
            min-height: 100vh;
            border-radius: 20px;
            padding: 20px;

            display: flex;
            flex-direction: column;
        }

        .top-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        h1 {
            margin-bottom: 10px;
        }

        .sub {
            color: gray;
            margin-bottom: 10px;
        }

        .warning {
            color: red;
            font-size: 13px;
            margin-bottom: 20px;
            display: none;
        }

        .cuisine-container {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
        }

        .cuisine {
            padding: 10px 18px;
            border-radius: 20px;
            background: #f0f0f0;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .cuisine.active {
            background: #ffe5dc;
            color: #ff7a45;
            font-weight: bold;
        }

        .bottom {
            margin-top: auto;
        }

        /* 🔥 BUTTON FIX */
        .continue-btn {
            display: block;
            width: 85%;
            margin: 30px auto;
            text-align: center;

            background: #ff7a45;
            color: #fff;
            text-decoration: none;

            padding: 14px;
            border-radius: 25px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="mobile-container">

    <div class="top-content">
        <h1>Choose Your Favourite Cuisine</h1>

        <p class="sub" id="counter">Select up to 5</p>

        <p class="warning" id="warning">Maksimal 5 pilihan</p>

        <div class="cuisine-container">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <button type="button" class="cuisine" onclick="toggle(this)">
                    <?= $row['name'] ?>
                </button>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="bottom">
        <form action="../auth/save_cuisine.php" method="POST">
            <input type="hidden" name="selected" id="selected">

            <!-- 🔥 FIX BUTTON -->
            <button type="submit" class="continue-btn">
                Continue
            </button>

        </form>
    </div>

</div>

<script>
let selected = [];

function toggle(el) {
    let value = el.innerText;
    let warning = document.getElementById("warning");

    if (selected.includes(value)) {
        selected = selected.filter(v => v !== value);
        el.classList.remove("active");
        warning.style.display = "none";
    } else {
        if (selected.length >= 5) {
            warning.style.display = "block";
            return;
        }
        selected.push(value);
        el.classList.add("active");
        warning.style.display = "none";
    }

    let text = selected.length === 0 
        ? "Select up to 5"
        : selected.length + " of 5 selected";

    document.getElementById("counter").innerText = text;
    document.getElementById("selected").value = selected.join(",");
}
</script>

</body>
</html>