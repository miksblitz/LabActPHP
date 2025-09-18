<?php
session_start();

// Show a message if available
$message = "";
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); // clear after showing
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login Page</title>
</head>
<body>
  <h2>Login</h2>

  <!-- Show message if set -->
  <?php if ($message): ?>
    <p style="color:green;"><?php echo $message; ?></p>
  <?php endif; ?>

  <form action="process.php" method="POST">
    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
  </form>

  <p>Don’t have an account? <a href="register.php">Register here</a></p>
</body>
</html>
