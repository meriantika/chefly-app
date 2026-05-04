<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chefly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- FIX PATH CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">

    <script>
        setTimeout(function() {
            window.location.href = "pages/home.php";
        }, 2500);
    </script>
</head>
<body>

<div class="mobile-container welcome-screen">
    <div class="welcome-content">
        <h1 class="welcome-brand">Chefly</h1>
        <p class="welcome-tagline">Tasty food for your family</p>
    </div>
</div>

</body>
</html>