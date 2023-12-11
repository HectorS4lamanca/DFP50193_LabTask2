<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Login Page</title>
    <style>
        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
    <script>
        <?php
        if (isset($_GET['error'])) {
            if ($_GET['error'] == 1) {
                echo "window.onload = function() { 
                        var errorMessage = document.createElement('div');
                        errorMessage.innerHTML = 'Invalid username or password. Please try again.';
                        errorMessage.className = 'error-message';
                        document.querySelector('.login-container').appendChild(errorMessage);
                    }";
            }
        }
        ?>
    </script>
</head>
<body class="login">
    <div class="login-container">
        
        <h2>Login</h2>

        <form action="loginProg.php" method="post">

            <label for="username">Username:</label>
            <input type="text" name="username" value="<?= isset($_COOKIE["user"]) ? $_COOKIE["user"] : '' ?>" required>

            <label for="password">Password:</label>
            <input type="password" name="password" value="<?= isset($_COOKIE["pass"]) ? $_COOKIE["pass"] : '' ?>" required>

            <label for="remember">Remember Me:</label>
            <input type="checkbox" name="remember" class="checkbox">

            <button type="submit">Login</button>

        </form>

    </div>
</body>
</html>
