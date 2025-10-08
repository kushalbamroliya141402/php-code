<?php
session_start();

$valid_username = "admin";
$valid_password = "password123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === $valid_username && $password === $valid_password) {

        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;

        echo "Login successful. Welcome, " . htmlspecialchars($username) . "!";
    } else {

        $_SESSION['loggedin'] = false;
        echo "Invalid username or password.";
    }
} else {
    echo "Please submit the login form.";
}
?>
