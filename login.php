<?php
session_start();

// DB connection
$host = "localhost";
$user = "root";
$password = ""; // default for XAMPP
$db = "mf_store"; // <--  DB name

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get and sanitize input
$email = trim($_POST['email']);
$pass = trim($_POST['password']);

// Query DB
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Verify
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    if (password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        header("Location: index.html"); // Redirect on success
        exit();
    }
}

echo "<script>alert('Invalid email or password'); window.location.href = 'login.html';</script>";
?>