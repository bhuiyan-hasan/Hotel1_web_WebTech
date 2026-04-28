<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    // PHP Validation & Security (Prepared Statements) [cite: 17, 18]
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass); // [cite: 21]
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['admin_user'] = $user; // Start Session
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Credentials'); window.location='login.php';</script>";
    }
}
?>