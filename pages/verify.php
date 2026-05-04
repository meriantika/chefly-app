<?php
$email = $_GET['email'] ?? '';
$error = $_GET['error'] ?? '';

// 🔥 HANDLE SUBMIT
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // nanti bisa tambahin validasi OTP di sini
    header("Location: verification_success.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verification - Chefly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="mobile-container">

    <div class="content">

        <h3 style="margin-bottom:10px;">Verification</h3>

        <h2 class="title" style="margin-bottom:10px;">
            Enter the code<br>to Verify Your Email
        </h2>

        <p class="desc">
            We have sent you email with a code<br>
            <b><?= $email ?></b>
        </p>

        <!-- ERROR -->
        <?php if ($error == 'invalid'): ?>
            <p class="error-text">Kode OTP salah</p>
        <?php endif; ?>

        <?php if ($error == 'expired'): ?>
            <p class="error-text">Kode OTP expired</p>
        <?php endif; ?>

        <!-- 🔥 FORM BARU -->
        <form method="POST">

            <input type="hidden" name="email" value="<?= $email ?>">

            <!-- OTP BOX -->
            <div class="otp-container">
                <input type="text" maxlength="1" class="otp-input" name="otp[]" oninput="move(this,0)">
                <input type="text" maxlength="1" class="otp-input" name="otp[]" oninput="move(this,1)">
                <input type="text" maxlength="1" class="otp-input" name="otp[]" oninput="move(this,2)">
                <input type="text" maxlength="1" class="otp-input" name="otp[]" oninput="move(this,3)">
                <input type="text" maxlength="1" class="otp-input" name="otp[]" oninput="move(this,4)">
                <input type="text" maxlength="1" class="otp-input" name="otp[]" oninput="move(this,5)">
            </div>

            <!-- 🔥 BUTTON FIX -->
            <button type="submit" class="btn-primary">Verify</button>

        </form>

        <p class="login-link">
            Don’t receive a code?<br>
            <a href="../auth/resend_otp.php?email=<?= $email ?>" class="resend">
                Resend Code
            </a>
        </p>

    </div>

</div>

<script>
function move(input, index) {
    let inputs = document.querySelectorAll('.otp-input');

    input.value = input.value.replace(/[^0-9]/g, '');

    if (input.value.length === 1 && index < inputs.length - 1) {
        inputs[index + 1].focus();
    }

    if (input.value.length === 0 && index > 0) {
        inputs[index - 1].focus();
    }
}
</script>

</body>
</html>