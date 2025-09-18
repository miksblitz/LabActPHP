<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $name = $_POST['name'];

    // Store the new user in session (for demo only)
    $_SESSION['registered_user'] = [
        "id" => 1,
        "email" => $email,
        "password" => $password, // ⚠️ plain text (not secure in real life)
        "name" => $name
    ];

    echo "Registration successful! <a href='login.php'>Go to Login</a>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
</head>
<body>
  <h2>Register</h2>
  <form method="POST" action="register.php">
    <label>Full Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button>
  </form>
  <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>
