<?php
include('../config/db_connect.php');

$token = $_POST['token'];
$password = $_POST['password'];
$confirm = $_POST['confirm'];

if ($password !== $confirm) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    exit;
}

$stmt = $conn->prepare("SELECT email FROM users WHERE reset_token=? AND reset_token_expiry > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Invalid or expired reset link!'); window.location='forget.php';</script>";
    exit;
}

$row = $result->fetch_assoc();
$email = $row['email'];

$hashed = password_hash($password, PASSWORD_DEFAULT);

$update = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_token_expiry=NULL WHERE email=?");
$update->bind_param("ss", $hashed, $email);
$update->execute();

echo "<script>alert('Password updated successfully! Please log in.'); window.location='signIn.php';</script>";
exit;
?>
