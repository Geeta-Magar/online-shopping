<?php
session_start();
require "connect.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

// Ensure DB connection
if (!$conn) {
    echo "<script>
        alert('Database connection is unavailable. Please try again later.');
        window.location.href = 'login.html';
    </script>";
    exit();
}

// Collect form inputs
$email    = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Validate inputs
if ($email === "" || $password === "") {
    echo "<script>
        alert('Email and password are required');
        window.location.href = 'login.html';
    </script>";
    exit();
}

// Prepare query
$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1");
if (!$stmt) {
    echo "<script>
        alert('Unable to process login right now');
        window.location.href = 'login.html';
    </script>";
    exit();
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Verify user
if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row["password"])) {
        // ✅ Set session values
        $_SESSION["user_logged_in"] = true;
        $_SESSION["user_id"]        = (int)$row["id"];
        $_SESSION["name"]           = $row["name"];
        $_SESSION["email"]          = $row["email"];

        // Restore cart if exists
        if (isset($_SESSION["user_carts"][$_SESSION["user_id"]])) {
            $_SESSION["cart"] = $_SESSION["user_carts"][$_SESSION["user_id"]];
        } else {
            $_SESSION["cart"] = [];
        }

        header("Location: home.php");
        exit();
    } else {
        echo "<script>
            alert('Incorrect password');
            window.location.href = 'login.html';
        </script>";
        exit();
    }
} else {
    echo "<script>
        alert('Email does not exist');
        window.location.href = 'login.html';
    </script>";
    exit();
}
?>
