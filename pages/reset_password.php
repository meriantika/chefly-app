<?php
$email = $_GET['email'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="mobile-container">
    <div class="content">

        <h2 class="title">New Password</h2>

        <!-- ✅ NOTIF SUKSES -->
        <?php if (isset($_GET['success'])): ?>
            <p style="color: green; text-align:center;">
                Password berhasil diubah
            </p>
        <?php endif; ?>

        <form action="../auth/process_reset.php" method="POST">

            <input type="hidden" name="email" value="<?= $email ?>">

            <input type="password" name="password" placeholder="New Password" class="input-field">

            <input type="password" name="confirm" placeholder="Confirm Password" class="input-field">

            <button class="btn-primary">Save Password</button>

        </form>

    </div>
</div>

</body>
</html>