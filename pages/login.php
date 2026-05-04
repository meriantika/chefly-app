<?php session_start();
$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Chefly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-header {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .login-header img {
            width: 130px; 
        }
        
        .btn-primary,
        .btn-social {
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

    <!-- ✅ HEADER BARU -->
    <div class="header">
        <a href="home.php" class="back"> < Back</a>
        <h3>Sign In</h3>
        <div></div>
    </div>

    <!-- IMAGE -->
    <div class="hero">
        <img src="../assets/img/chef.jpg" alt="Chef">
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- NOTIF -->
        <?php if (isset($_GET['success']) && $_GET['success'] == 'reset'): ?>
            <p class="success-text">
                Password berhasil diubah, silakan login
            </p>
        <?php endif; ?>

        <h2 class="title">Let's Cook Again</h2>

        <form action="../auth/process_login.php" method="POST" onsubmit="return validateLogin()">

            <input type="email" name="email" placeholder="Email Address"
                class="input-field <?= ($error == 'email' || $error == 'empty') ? 'error' : '' ?>">

            <?php if ($error == 'email'): ?>
                <p class="error-text">Email tidak valid / tidak ditemukan</p>
            <?php endif; ?>

            <?php if ($error == 'empty'): ?>
                <p class="error-text">Semua field wajib diisi</p>
            <?php endif; ?>

            <!-- 🔥 TAMBAHAN DI SINI -->
            <?php if ($error == 'not_verified'): ?>
                <p class="error-text">Akun belum diverifikasi</p>
            <?php endif; ?>

            <input type="password" name="password" placeholder="Password"
                class="input-field <?= ($error == 'password' || $error == 'empty') ? 'error' : '' ?>">

            <?php if ($error == 'password'): ?>
                <p class="error-text">Password salah</p>
            <?php endif; ?>

            <button class="btn-primary">Sign In</button>

        </form>

        <p class="login-link">
            <a href="forgot_password.php">Forgot Password?</a>
        </p>

        <p class="login-link">
            Don’t have an account?
            <a href="register.php">Sign Up</a>
        </p>

    </div>

</div>

<script>
function validateLogin() {
    let email = document.querySelector("input[name='email']").value.trim();
    let password = document.querySelector("input[name='password']").value.trim();

    if (email === "" || password === "") {
        alert("Email & Password wajib diisi");
        return false;
    }

    if (!email.includes("@")) {
        alert("Format email tidak valid");
        return false;
    }

    if (password.length < 6) {
        alert("Password minimal 6 karakter");
        return false;
    }

    return true;
}
</script>

</body>
</html>