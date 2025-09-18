<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    echo "You must log in first. <a href='login.php'>Login</a>";
    exit;
}

// GET parameter check
if (isset($_GET['user']) && $_GET['user'] == $_SESSION['user']['id']) {
    $user = $_SESSION['user'];
} else {
    echo "Invalid user or access denied.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Profile Page</title>
</head>
<body>
  <h2>Welcome to your Profile</h2>
  <p><strong>Name:</strong> <?php echo $user['name']; ?></p>
  <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
  <p><strong>User ID:</strong> <?php echo $user['id']; ?></p>

  <br>
  <a href="login.php">Logout</a>
</body>
</html>
