<?php
require "connect.php";
session_start();

// Only allow POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.html");
    exit();
}

// Ensure DB connection
if (!$conn) {
    echo "<script>
        alert('Database connection is not available right now. Please try again later.');
        window.location.href = 'signup.html';
    </script>";
    exit();
}

// Collect inputs
$name             = trim($_POST["name"] ?? "");
$phone            = trim($_POST["phone"] ?? "");
$email            = trim($_POST["email"] ?? "");
$password         = $_POST["password"] ?? "";
$password_confirm = $_POST["password_confirm"] ?? "";

// Validate inputs
if ($name === "") {
    echo "<script>alert('Please enter your name');window.location.href='signup.html';</script>"; exit();
}
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    echo "<script>alert('Enter a valid 10-digit phone number');window.location.href='signup.html';</script>"; exit();
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Valid email is required');window.location.href='signup.html';</script>"; exit();
}
if (strlen($password) < 6) {
    echo "<script>alert('Password must be at least 6 characters');window.location.href='signup.html';</script>"; exit();
}
if (!preg_match("/[a-z]/i", $password)) {
    echo "<script>alert('Password must contain at least one letter');window.location.href='signup.html';</script>"; exit();
}
if (!preg_match("/[0-9]/", $password)) {
    echo "<script>alert('Password must contain at least one number');window.location.href='signup.html';</script>"; exit();
}
if ($password !== $password_confirm) {
    echo "<script>alert('Passwords do not match');window.location.href='signup.html';</script>"; exit();
}

// Check if email exists
$checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
if (!$checkStmt) {
    echo "<script>alert('Unable to validate your account right now. Please try again.');window.location.href='signup.html';</script>"; exit();
}
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();
if ($checkResult && $checkResult->num_rows > 0) {
    $checkStmt->close();
    echo "<script>alert('Email already exists');window.location.href='signup.html';</script>"; exit();
}
$checkStmt->close();

// Insert new user
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$insertStmt = $conn->prepare("INSERT INTO users(name, phone, email, password) VALUES(?, ?, ?, ?)");
if (!$insertStmt) {
    echo "<script>alert('Unable to create your account right now. Please try again.');window.location.href='signup.html';</script>"; exit();
}
$insertStmt->bind_param("ssss", $name, $phone, $email, $hashedPassword);

if ($insertStmt->execute()) {
    $insertStmt->close();
    $conn->close();
    header("Location: signup-success.html");
    exit();
}

// Handle failure
$errorMessage = $insertStmt->error;
$insertStmt->close();
$conn->close();
echo "<script>alert('Signup failed: " . addslashes($errorMessage) . "');window.location.href='signup.html';</script>";
exit();
?>
