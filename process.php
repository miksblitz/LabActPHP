<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if a user has registered
    if (isset($_SESSION['registered_user'])) {
        $registered = $_SESSION['registered_user'];

        if ($email === $registered['email'] && $password === $registered['password']) {
            // Save login info in session
            $_SESSION['user'] = [
                "id" => $registered['id'],
                "email" => $registered['email'],
                "name" => $registered['name']
            ];

            // Redirect with GET
            header("Location: profile.php?user=" . $registered['id']);
            exit;
        } else {
            echo "Invalid login credentials. <a href='login.php'>Try again</a>";
        }
    } else {
        echo "No registered user found. <a href='register.php'>Register here</a>";
    }
} else {
    echo "Invalid request.";
}
