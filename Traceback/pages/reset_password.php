<?php
include '../config/db_connect.php';

if (!isset($_GET['token'])) {
    die("Invalid reset link!");
}

$token = $_GET['token'];

// Fetch user by token
$query = mysqli_query($conn, "SELECT * FROM users WHERE reset_token='$token' LIMIT 1");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    die("Invalid or expired token!");
}

// Handle password reset form submission
if (isset($_POST['reset'])) {
    $newPass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,
        "UPDATE users SET password='$newPass', reset_token=NULL WHERE reset_token='$token'"
    );

    echo "<script>alert('Password updated! Login with new password.'); window.location='signIn.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password - Traceback</title>
<link rel="stylesheet" href="../assets/styles/reset_password.css">
</head>
<body>

<div class="reset-container">
  <div class="reset-box">
    <img src="../assets/image/tb.png" class="logo" alt="Traceback Logo">
    <h2>Reset Your Password</h2>
    <p>Enter a new password for your account</p>

    <form method="POST">
      <input type="password" name="password" placeholder="New Password" required>
      <button type="submit" name="reset">Update Password</button>
    </form>

    <a href="signIn.php" class="back-link">Back to Sign In</a>
  </div>
</div>

</body>
</html>
