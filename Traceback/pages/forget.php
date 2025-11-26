<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - TRACEBACK</title>
  <link rel="stylesheet" href="../assets/styles/forget.css">
</head>
<body>
  <div class="forgot-container">
    <div class="forgot-box">
      <h2>Forgot Password?</h2>
      <p>Enter your registered email or phone number and we’ll send you instructions to reset your password.</p>

      <form action="send_reset.php" method="POST">
        <label for="email">Email</label>
        <input type="text" id="email" name="email" placeholder="Enter your email or number" required>
        <button type="submit">Send Reset Link</button>
      </form>

      <div id="message" class="confirmation-message">
         A reset link has been sent to your email or number!
      </div>

      <a href="../pages/signIn.php" class="back-link">← Back to Sign In</a>
    </div>
  </div>
</body>
</html>
