<?php
include("WP0r.php");
$name =htmlspecialchars($_POST['fname'] . " " . $_POST['lname']);
$email = $_POST['email'];
$password = htmlspecialchars($_POST['password']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<link rel='stylesheet' href='poppins-webfont/style.css'>";
    echo"
<style>
            h2 {
            font-family: Poppins Bold;
            background-image: linear-gradient(to right ,rgba(31, 142, 179, 0.85),rgba(88, 20, 125, 0.74), #753c66c9, rgba(31, 142, 179, 0.85),rgba(31, 142, 179, 0.85), rgba(195, 0, 150, 0.85), rgba(0, 201, 215, 0.85));
            color:transparent;
            background-clip:text;
            }
</style>
    ";
    if ($name == "") {
        echo "<h2>Name is required <br></h2>";
    }
    elseif ($name != "") {
        echo "<h2>Name : " . $name. "<br></h2>";
    };

    if ($password == "") {
        echo "<h2>Password is required <br></h2>";
    } 
    elseif ($password != "") {
        echo "<h2>Password : Confidential <br></h2>";
    };
    echo "<h2>Thanks for your cooperation, your information is being processed</h2>";
};
$stmt = $conn->prepare("INSERT INTO `Users`(`Name`,`Email`, `Password`) VALUES ('$name', '$email', '$password');");
$stmt->execute();
?>