<?php
session_start();
$error = "";

if (isset($_SESSION['error'])){
    $error = $_SESSION['error'];
    unset($_SESSION['error']); // clear after showing
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
        <style>
            .error {
                color: red;
                font-weight: bold;
                margin-bottom: 10px;
            }
        </style>
    </head>
    <body>
        <h2>Login</h2>

        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        

        <form action="authenticate.php" method="post">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit">Login</button>
        </form>

        <p>No account? <a href="register.php">Create one</a></p>
    </body>
</html>