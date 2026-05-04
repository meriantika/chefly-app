<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Verification Success</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f5f5f5;
}

/* TITLE ATAS */
.page-title {
    text-align: center;
    margin-top: 40px;
    font-weight: bold;
}

/* WRAPPER FULL */
.wrapper {
    height: calc(100vh - 80px);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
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
    font-size: 35px;
    color: #ff7a45;
    margin-bottom: 20px;
}

/* TEXT */
h2 {
    margin-bottom: 10px;
}

p {
    color: #777;
    font-size: 14px;
    text-align: center;
}

/* BUTTON */
button {
    margin-top: 40px;
    padding: 14px;
    width: 80%;
    max-width: 300px;
    border-radius: 30px;
    border: none;
    background: #ff7a45;
    color: white;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
}
</style>
</head>

<body>

<h3 class="page-title">Verification</h3>

<div class="wrapper">

    <div class="icon">✔</div>

    <h2>Verification Success</h2>
    <p>Your account is ready,<br>Happy cooking :)</p>

    <button onclick="location.href='login.php'">Continue</button>

</div>

</body>
</html>