<?php
session_start();
include('config/db_connect.php');

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Incorrect password!'); window.history.back();</script>";
    }

} else {
    echo "<script>alert('Email not found!'); window.history.back();</script>";
}
?>
