<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - Traceback</title>
  <link rel="stylesheet" href="../assets/styles/welcome.css">
</head>
<body>
  <div class="container">
    <div class="signin-card">
      <div class="logo-box">
        <img src="../assets/image/tb.png" alt="Traceback Logo" class="logo">
        <h2>Welcome Back!</h2>
        <p class="subtitle">Sign in to track your lost and found items.</p>
      </div>

      <form action="../login.php" method="POST">
        <div class="input-group">
          <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-group">
          <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" class="btn primary">Sign In</button>
      </form>

      <a href="forget.php" class="forgot">Forgot Password?</a>
      <a href="signUp.php" class="btn secondary">Create Account</a>

    </div>
  </div>

</body>
</html>
