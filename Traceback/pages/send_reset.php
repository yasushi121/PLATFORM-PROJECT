<?php
include '../config/db_connect.php';

if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");

    if (mysqli_num_rows($check) > 0) {

        $token = md5(uniqid(rand(), true));

        $update = mysqli_query($conn, "UPDATE users SET reset_token='$token' WHERE email='$email'");

        if ($update) {
            $resetLink = "http://localhost/Traceback/pages/reset_password.php?token=$token";

            echo "
            <script>
                alert('A password reset link has been generated. Copy the link from screen.');
            </script>
            ";

            echo "<div style='padding:20px; font-size:18px; font-family:Arial;'>
                    <b>Reset Password Link:</b><br><br>
                    <a href='$resetLink'>$resetLink</a><br><br>
                    Copy or click the link and paste it in your browser to reset password.
                  </div>";
            exit;
        } else {
            echo "<script>alert('Something went wrong while generating reset link.'); window.location='forgot_password.php';</script>";
        }

    } else {
        echo "<script>alert('Email not found.'); window.location='forgot_password.php';</script>";
    }

} else {
    header("location: forgot_password.php");
    exit;
}
?>
