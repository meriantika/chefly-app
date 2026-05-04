<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eaeaea;

    display: flex;
    justify-content: center;
}

/* FRAME HP */
.mobile {
    width: 100%;
    max-width: 390px;
    height: 100vh;
    background: #f5f5f5;
    position: relative;
    overflow: hidden;
}

/* CONTENT */
.content {
    text-align: center;
    padding: 40px 25px;
}

/* TITLE */
h2 {
    margin-bottom: 10px;
    font-size: 20px;
}

/* DESC */
.desc {
    font-size: 13px;
    color: #777;
    line-height: 1.5;
    margin-bottom: 25px;
}

/* INPUT */
input {
    width: 100%;
    padding: 14px;
    border-radius: 30px;
    border: none;
    background: #eee;
    margin-bottom: 20px;
    outline: none;
    font-size: 14px;
}

/* BUTTON */
button {
    width: 100%;
    padding: 14px;
    border-radius: 30px;
    border: none;
    background: #ff7a45;
    color: white;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
}

/* HOME INDICATOR */
.home-bar {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    width: 120px;
    height: 5px;
    background: black;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="mobile">

    <!-- CONTENT -->
    <div class="content">
        <h2>Forgot Password</h2>

        <p class="desc">
            Enter the email address associated with your account and we'll send you a link to reset your password.
        </p>

        <form action="../auth/process_forgot.php" method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <button type="submit">Continue</button>
        </form>
    </div>

    <!-- HOME INDICATOR -->
    <div class="home-bar"></div>

</div>

</body>
</html>