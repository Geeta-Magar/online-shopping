<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION["email"])) {
    header("Location: login.html");
    exit();
}

// Get total amount
$totalAmount = isset($_SESSION["gTotal"]) ? (int)$_SESSION["gTotal"] : 0;

// Clear cart after payment
if (isset($_SESSION["cart"])) {
    unset($_SESSION["cart"]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <link rel="stylesheet" href="styleee.css">
    <style>
        .container { text-align: center; margin-top: 40px; }
        h2 { background: black; color: antiquewhite; padding: 10px; }
        .btn { background: #b67352; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 5px; }
        .btn-outline { background: transparent; border: 1px solid #b67352; color: #b67352; }
    </style>
</head>
<body>

<header id="header">
    <a href="home.php" class="nav-logo">
        <img src="../images/l3.png" alt="Royal Butterfly">
    </a>
    <ul id="navbar">
        <li><a href="home.php">Home</a></li>
        <li><a href="shop.php">Shop</a></li>
        <li><a href="contact.php">Contact</a></li>
        <?php if (isset($_SESSION["email"])) { ?>
            <li><a href="customer_order.php">My Orders</a></li>
            <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        <?php } else { ?>
            <li><a href="login.html"><i class="bi bi-person-fill"></i> Login</a></li>
        <?php } ?>
    </ul>
</header>

<section>
    <div class="container">
        <h2>Order Details</h2>
        <h3>Thank You!</h3>
        <p>Your order has been placed successfully.</p>
        <p><a href="shop.php">Click here</a> to continue shopping.</p>

        <h4>