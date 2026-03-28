<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>My login project</h2>
    <hr>
    <h3>Sign up</h3>
    <div>
        <form action="process.php" method="POST" autocomplete="on">
            <label for="username">Username: </label>
            <input type="text" name="username" class="s1" id="username" required><br><br>
            <label for="password">Password:  </label>
            <input type="password" name="password" class="s1" id="password" autocomplete="off"><br><br>
            <input type="Submit">
        </form>
    </div>

    <div>
        <h3>To Login</h3>
        <p>click on the below button to login directly</p>
        <button><a href="login.php">Login</a></button>
    </div>
    
</body>
</html>