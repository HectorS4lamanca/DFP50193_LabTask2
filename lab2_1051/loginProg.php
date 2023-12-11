<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $validUsername = "azfar";
    $validPassword = "azfar";

    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == $validUsername && $password == $validPassword) {
        $_SESSION["username"] = $username;

        if (isset($_POST["remember"])) {
            setcookie("user", $username, time() + 300, '/'); 
            setcookie("pass", $password, time() + 300, '/');
            
        } else {

            setcookie("user", "", time() - 3600, '/');
            setcookie("pass", "", time() - 3600, '/');
        }

        header("Location: home.php");
        exit();

    } else {
        header("Location: login.php?error=1");
        exit();
    }

} else {

    header("Location: login.php");
    exit();
}
?>
