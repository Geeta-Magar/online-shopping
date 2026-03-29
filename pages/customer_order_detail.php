<?php
require "connect.php";
session_start();

/* =======================
   AUTHENTICATION CHECK
======================= */
if (!isset($_SESSION["email"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

/* =======================
   INITIAL VARIABLES
======================= */
$orderId = isset($_GET["order_id"]) ? (int) $_GET["order_id"] : 0;
$userId  = (int) $_SESSION["user_id"];

$order = null;
$orderItems = [];
$pageError = null;

/* =======================
   VALIDATE ORDER ID
======================= */
if ($orderId <= 0) {
    $pageError = "No order selected.";
}

/* =======================
   FETCH ORDER DATA
======================= */
if ($conn && $orderId > 0) {

    $orderStmt = $conn->prepare("
        SELECT order_id, name, order_price, order_status, u_phone, user_address, order_date
        FROM orders
        WHERE order_id = ? AND uid = ?
        LIMIT 1
    ");

    if ($orderStmt) {
        $orderStmt->bind_param("ii", $orderId, $userId);
        $orderStmt->execute();
        $result = $orderStmt->get_result();

        if ($result && $result->num_rows === 1) {
            $order = $result->fetch_assoc();

            /* =======================
               FETCH ORDER ITEMS
            ======================= */
            $itemsStmt = $conn->prepare("
                SELECT product_name, product_image, price, quantity
                FROM order_items
                WHERE order_id = ? AND uid = ?
                ORDER BY id ASC
            ");

            if ($itemsStmt) {
                $itemsStmt->bind_param("ii", $orderId, $userId);
                $itemsStmt->execute();
                $itemsResult = $itemsStmt->get_result();

                if ($itemsResult) {
                    $orderItems = $itemsResult->fetch_all(MYSQLI_ASSOC);
                }

                $itemsStmt->close();
            }

        } else {
            $pageError = "Order not found.";
        }

        $orderStmt->close();
    }

} elseif (!$conn) {
    $pageError = "Database connection is unavailable.";
}

/* =======================
   CART COUNT
======================= */
$cartCount = isset($_SESSION["cart"]) ? count($_SESSION["cart"]) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order #<?= $orderId; ?> — Details</title>
    <link rel="stylesheet" href="styleee.css">
</head>
<body>

<!-- =======================
     HEADER
======================= -->
<header id="header">
    <a href="home.php" class="nav-logo">
        <img src="../images/l3.png" alt="Logo">
    </a>

    <ul id="navbar">
        <li><a href="home.php">Home</a></li>
        <li><a href="shop.php">Shop</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a class="active" href="customer_order.php">My Orders</a></li>

        <li>
            <a href="mycart.php" class="cart-link">
                Cart
                <?php if ($cartCount > 0): ?>
                    <span class="cart-count"><?= $cartCount; ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li>
            <?php if (isset($_SESSION["email"])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.html">Login</a>
            <?php endif; ?>
        </li>
    </ul>
</header>

<!-- =======================
     ORDER DETAILS
======================= -->
<div class="order-detail-wrapper">

    <a href="customer_order.php" class="btn">← Back to My Orders</a>

    <?php if ($pageError): ?>
        <div class="order-detail-error">
            <?= htmlspecialchars($pageError); ?>
        </div>

    <?php elseif ($order): ?>
        <div class="order-summary-panel">
            <h3>Order #<?= (int)$order["order_id"]; ?></h3>
            <p><strong>Date:</strong> <?= htmlspecialchars($order["order_date"]); ?></p>
            <p><strong>Status:</strong> <?= htmlspecialchars($order["order_status"]); ?></p>
            <p><strong>Total:</strong> Rs. <?= htmlspecialchars($order["order_price"]); ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($order["u_phone"]); ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($order["user_address"]); ?></p>
        </div>

        <!-- =======================
             ORDER ITEMS
        ======================= -->
        <div class="order-items">
            <h4>Items</h4>

            <?php if (!empty($orderItems)): ?>
                <?php foreach ($orderItems as $item): ?>
                    <div class="order-item">
                        <img src="../images/<?= htmlspecialchars($item["product_image"]); ?>" alt="">
                        <div>
                            <p><?= htmlspecialchars($item["product_name"]); ?></p>
                            <p>Price: Rs. <?= htmlspecialchars($item["price"]); ?></p>
                            <p>Qty: <?= htmlspecialchars($item["quantity"]); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No items found.</p>
            <?php endif; ?>

        </div>
    <?php endif; ?>

</div>

</body>
</html>