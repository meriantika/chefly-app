<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Choose Cuisine</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .chip-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
        }

        .chip {
            padding: 10px 18px;
            border-radius: 20px;
            background: #f1f1f1;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .chip.active {
            background: #ff7a45;
            color: #fff;
        }

        .btn-primary, .btn-social {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 10px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 50px auto 25px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="mobile-container">

    <div class="content">

        <h2 class="title">Choose Your Favourite Cuisine</h2>
        <p class="desc">Pick what you like</p>

        <form action="../auth/save_cuisine.php" method="POST" id="cuisineForm">

            <div class="chip-container">

                <div class="chip">Chinese</div>
                <div class="chip">Indonesian</div>
                <div class="chip">Japanese</div>
                <div class="chip">Italian</div>
                <div class="chip">American</div>
                <div class="chip">Mexican</div>
                <div class="chip">Thai</div>
                <div class="chip">Indian</div>

            </div>

            <!-- hasil pilihan -->
            <input type="hidden" name="cuisine" id="cuisineInput">

            <button class="btn-primary">Continue</button>

        </form>

    </div>

</div>

<script>
let selected = [];

document.querySelectorAll('.chip').forEach(chip => {
    chip.addEventListener('click', function() {

        this.classList.toggle('active');

        let value = this.innerText;

        if (selected.includes(value)) {
            selected = selected.filter(item => item !== value);
        } else {
            selected.push(value);
        }

        document.getElementById('cuisineInput').value = selected.join(',');
    });
});
</script>

</body>
</html>