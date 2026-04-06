<?php

session_start();

// Username & password yang diperbolehkan
$valid_user = "taufik";
$valid_pass = "wabula";

$username = $_POST['username'];
$password = $_POST['password'];

if ($username === $valid_user && $password === $valid_pass) {
    $_SESSION['username'] = $username;
    header("Location: dashboard.php	");
    exit();
} else {
    echo "<script>alert('Username atau password salah!'); window.location='formlogin.php';</script>";
}
?>
