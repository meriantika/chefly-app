<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Password Changed</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f5f5;

    display: flex;
    justify-content: center;
}

.mobile {
    width: 100%;
    max-width: 390px;
    min-height: 100vh;
    background: #f5f5f5;
    position: relative;
}

/* TITLE */
.page-title {
    text-align: center;
    padding-top: 40px;
    font-weight: bold;
}

/* CONTENT */
.content {
    text-align: center;
    margin-top: 80px;
    padding: 0 25px;
}

/* ICON */
.icon {
    width: 80px;
    height: 80px;
    background: #ffe5dc;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 20px;
    font-size: 35px;
    color: #ff7a45;
}

/* TEXT */
h2 {
    margin-bottom: 10px;
}

p {
    color: #777;
    font-size: 14px;
    line-height: 1.5;
}

/* BUTTON */
button {
    position: absolute;
    bottom: 40px;
    left: 50%;
    transform: translateX(-50%);
    width: 80%;
    max-width: 300px;

    padding: 14px;
    border-radius: 30px;
    border: none;
    background: #ff7a45;
    color: white;
    font-weight: bold;
    font-size: 16px;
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

    <div class="page-title">Forgot Password</div>

    <div class="content">
        <div class="icon">✔</div>

        <h2>Password Changed</h2>

        <p>
            Your new password is ready,<br>
            Let's use your new password<br>
            Happy cooking :
        </p>
    </div>

    <button onclick="location.href='login.php'">Continue</button>

    <div class="home-bar"></div>

</div>

</body>
</html>