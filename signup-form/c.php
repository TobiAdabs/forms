<!DOCTYPE html>
<html lang="en">
<link rel="icon" href="user-pen.svg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="poppins-webfont/style.css">
</head>
<body>
    <form action="" method="post" class="container">
        <h2>Register</h2>
        <hr class="hr">
        <div>
            <input type="text" placeholder="Name" name="username" class="input" required>
            <input type="email" placeholder="Email" class="input" required name="email">
            <input type="password" placeholder="Password" name="password" class="input" required>
            <input type="password" placeholder="Confirm Password" name="c_password" class="input" required>
        </div>
        <button class="log-button">Sign Up</button>
        <div class="account">
            <span>Have an Account ?</span>
            <span class="span">Login Here</span>
        </div>
    </form>
</body>
</html>
<?php
$password = $_POST['password'];
$username = $_POST['username'];
$email = $_POST['email'];
$c_password = $_POST['c_password'];
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if (strlen($username) < 15) {
        echo "Username has the required string length". "<br>";
    };

    if (strlen($password) > 8) {
        echo "This password is too large"."<br>";
    }
    else {
        echo "Password has the required length", "<br>";
    };
    echo 'Hello ' . $username;
};
?>