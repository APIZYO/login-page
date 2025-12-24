<?php
session_start();
include 'config.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['username'] = $user['username'];
    header("Location: dashboard.php");
}   else {
    $_SESSION['error'] = "Invalid username or password";
    header("Location: login.php");
    exit();
    //echo "Invalid username or password <br><br>";
    //echo "<a href='login.php'>Back To Login</a>";
}
?>