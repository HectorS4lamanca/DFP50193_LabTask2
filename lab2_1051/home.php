<?php
session_start();

if (!isset($_SESSION["username"]) && isset($_COOKIE["user"])) {
    $_SESSION["username"] = $_COOKIE["user"];
}

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Home Page</title>
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo $_SESSION["username"]; ?></h1>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
