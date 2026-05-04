<?php
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? ''; 
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sign Up - Chefly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="mobile-container">

    <!-- HEADER -->
    <div class="header">
        <a href="register.php" class="back"> < Back</a>
        <h3>Sign Up</h3>
        <div></div>
    </div>

    <!-- AVATAR -->
    <div class="avatar-group">
        <img src="../assets/img/user1.jpg" class="avatar a1">
        <img src="../assets/img/user2.jpg" class="avatar a2">
        <img src="../assets/img/user3.jpg" class="avatar a3">
        <img src="../assets/img/user4.jpg" class="avatar a4">
        <img src="../assets/img/user5.jpg" class="avatar a5">
    </div>

    <div class="content">

        <h2 class="title">Cooking with 49.000+ Users</h2>

        <?php if ($success == '1'): ?>
            <p style="color:green; font-size:13px;">Registrasi berhasil 🎉</p>
        <?php endif; ?>

        <form action="../auth/process_register.php" method="POST" onsubmit="return validateRegister()">
        
            <!-- NAME -->
            <div class="row">
                <input type="text" name="first_name" placeholder="First Name"
                    class="input-field <?= $error == 'empty' ? 'error' : '' ?>">

                <input type="text" name="last_name" placeholder="Last Name"
                    class="input-field <?= $error == 'empty' ? 'error' : '' ?>">
            </div>

            <!-- EMAIL -->
            <input type="email" name="email" placeholder="Email Address"
                class="input-field <?= ($error == 'email' || $error == 'exist') ? 'error' : '' ?>">

            <?php if ($error == 'email'): ?>
                <p class="error-text">Enter valid email format i.e email@email.com</p>
            <?php endif; ?>

            <!-- 🔥 TAMBAHAN ERROR EXIST -->
            <?php if ($error == 'exist'): ?>
                <p class="error-text">Email sudah terdaftar</p>
            <?php endif; ?>

            <!-- PASSWORD -->
            <input type="password" name="password" placeholder="Password"
                class="input-field <?= $error == 'password' ? 'error' : '' ?>">

            <!-- CONFIRM PASSWORD -->
            <input type="password" name="confirm_password" placeholder="Re-enter Password"
                class="input-field <?= $error == 'password' ? 'error' : '' ?>">

            <button class="btn-primary">Sign Up</button>

        </form>

        <p class="login-link">
            Already have an account?
            <a href="login.php">Sign In</a>
        </p>

    </div>

</div>

<script>
function validateRegister() {
    let first = document.querySelector("input[name='first_name']");
    let last = document.querySelector("input[name='last_name']");
    let email = document.querySelector("input[name='email']");
    let password = document.querySelector("input[name='password']");
    let confirm = document.querySelector("input[name='confirm_password']");

    document.querySelectorAll(".error-text").forEach(e => e.remove());
    document.querySelectorAll(".input-field").forEach(i => i.classList.remove("error"));

    let valid = true;

    function showError(input, message) {
        let el = document.createElement("p");
        el.className = "error-text";
        el.innerText = message;
        input.after(el);
        input.classList.add("error");
        valid = false;
    }

    // kosong
    if (first.value === "" || last.value === "" || email.value === "" || password.value === "" || confirm.value === "") {
        alert("Semua field wajib diisi");
        return false;
    }

    // email
    if (!email.value.includes("@")) {
        showError(email, "Email tidak valid");
    }

    // password panjang
    if (password.value.length < 6) {
        showError(password, "Password minimal 6 karakter");
    }

    // password match
    if (password.value !== confirm.value) {
        showError(confirm, "Password tidak sama");
    }

    return valid;
}
</script>

</body>
</html>