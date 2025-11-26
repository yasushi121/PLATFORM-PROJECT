<?php
include('../config/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$hashed')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Account created successfully!'); window.location='signIn.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - Traceback</title>
  <link rel="stylesheet" href="../assets/styles/signUp.css">
</head>
<body>
  <div class="container">
    <div class="signup-card">
      <div class="logo-box">
        <img src="../assets/image/tb.png" class="logo">
        <h2>Create an Account</h2>
        <p class="subtitle">Join Traceback and help connect lost items with their owners.</p>
      </div>

      <form id="signupForm" method="POST" action="">
        <div class="input-group">
          <input type="text" name="full_name" placeholder="Full Name" required>
        </div>

        <div class="input-group">
          <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-group">
          <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="input-group">
          <input type="password" name="confirm" placeholder="Confirm Password" required>
        </div>

        <button type="submit" class="signup-btn">Sign Up</button>
        
        <div class="under-text">
  <p>Already have an account?
    <a href="signIn.php">Sign In</a>
  </p>
</div>

      </form>
    </div>
  </div>
</body>
</html>
