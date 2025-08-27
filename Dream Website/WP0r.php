<?php
$server = "localhost";
$user = "root";
$pass = "";
$dbname = "login";

try {
    $conn = new PDO("mysql:host=$server;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<h2>Connected Successfully</h2>";
} catch(PDOException $e) {
    die("Connection failure:  " . "<br> $e-> getMessage() <br>");
};
?>