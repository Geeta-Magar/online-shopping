<?php
session_start();

// Read order status from redirect
$status = $_GET["order_status"] ?? "Order processed.";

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
        .success-box {
            text-align: center;
            margin: 40px auto;
            max-width: 600px;
            padding: 30px;
            border: 2px solid #4CAF50;
            border-radius: 12px;
            background: #f6fff6;
            color: #2e7d32;
            font-size: 18px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .success-box i {
            font-size: 48px;
            color: #4CAF50;
            margin-bottom: 16px;
        }
        .btn {
            background: #b67352;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #9e5f3e;
        }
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
    <div class="success-box">
        <i class="bi bi-check-circle-fill"></i>
        <h2>Order Confirmation</h2>
        <p><?php echo htmlspecialchars($status); ?></p>
        <p>Order ID: <?php echo $_SESSION["order_id"]; ?></p>
        <p>Total Amount: Rs <?php echo $totalAmount; ?></p>
        <a href="shop.php" class="btn">Continue Shopping</a>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <p>&copy; 2024 Royal Butterfly. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
