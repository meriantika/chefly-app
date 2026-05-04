<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Account - Chefly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    .btn-social,
    .btn-primary {
        width: 90% !important;
        padding: 14px;
        border-radius: 25px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .btn-social,
    .btn-primary {
        margin-bottom: 12px; 
    }
    .hero {
    width: 100% !important;
    padding: 0 !important; /* 🔥 hilangkan jarak kiri kanan */
}

.register-img {
    width: 100% !important;
    height: 200px;
    object-fit: cover;
    display: block;
    border-radius: 25px 25px 0 0;
}
    </style>
</head>
<body>

<div class="mobile-container">

    <!-- IMAGE -->
    <div class="hero">
        <img src="../assets/img/food.jpg" class="register-img">
    </div>

    <!-- CONTENT -->
    <div class="content">

        <h2 class="title">Create an Account</h2>
        <p class="desc">Get 3 cooking lesson for free every day!</p>

        <!-- APPLE -->
        <a href="apple_login.php" class="btn-social apple">
            <img src="../assets/img/apple.jpg" class="icon">
            Continue with Apple
        </a>

        <!-- GOOGLE -->
        <a href="google_login.php" class="btn-social google">
            <img src="../assets/img/google.jpg" class="icon">
            Continue with Google
        </a>

        <!-- EMAIL (PINDAH HALAMAN) -->
        <a href="register_form.php" class="btn-primary">
            <img src="../assets/img/email.webp" class="icon">
            Continue with Email
        </a>

        <p class="login-link">
            Already have an account?
            <a href="login.php">Sign In</a>
        </p>

    </div>

</div>

</body>
</html>