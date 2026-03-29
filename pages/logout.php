<?php
session_start();

// If user is logged in
if (isset($_SESSION["email"]) && isset($_SESSION["user_id"])) {
    // Save current cart for this user
    if (!isset($_SESSION["user_carts"]) || !is_array($_SESSION["user_carts"])) {
        $_SESSION["user_carts"] = [];
    }
    $_SESSION["user_carts"][$_SESSION["user_id"]] = $_SESSION["cart"] ?? [];

    // Clear user session data
    unset($_SESSION["user_id"]);
    unset($_SESSION["name"]);
    unset($_SESSION["email"]);
    unset($_SESSION["gTotal"]);
    unset($_SESSION["order_id"]);

    // Redirect to login
    header("Location: login.html");
    exit();
}

// If no user logged in, go home
header("Location: home.php");
exit();
