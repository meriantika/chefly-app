<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chefly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="/chefly-app/assets/css/style.css">

    <style>
        .hero {
            height: 320px;
            overflow: hidden;
            border-radius: 25px 25px 0 0;
        }

        .hero img {
            width: 100%;
            height: 140%;
            object-fit: cover;
            object-position: center 45%;
        }

        .hero .overlay {
            top: 0px !important;
        }

        .hero .tagline {
            color: #757171 !important;
        }

        .hero + .content .btn-primary {
            width: 65% !important;      
            margin: 30px auto !important; 
            padding: 12px 0 !important;
            display: block;
            text-align: center;
        }
        .hero + .content {
            margin-top: 40px !important; 
        }
    </style>
</head>
<body>

<div class="mobile-container">

    <!-- HERO -->
    <div class="hero">
        <img src="../assets/img/food.jpg" alt="Food">

        <div class="overlay">
            <div class="brand">Chefly</div>
            <div class="tagline">Tasty food for your family</div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="title">Ready to serve tasty food?</div>

        <div class="desc">
            BeautyFood provide you clear explanation tutorial with 
            complete cooking best practice only for you.
        </div>

        <a href="register.php" class="btn-primary">
            Start Cooking
        </a>
    </div>

</div>

</body>
</html>