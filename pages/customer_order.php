<?php
require "connect.php";
session_start();

// Ensure user is logged in
if (!isset($_SESSION["email"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$userId   = (int)$_SESSION["user_id"];
$userName = $_SESSION["name"] ?? "User";
$orders   = null;
$pageError = null;

if ($conn) {
    $stmt = $conn->prepare(
        "SELECT order_id, name, order_price, order_status, u_phone, user_address, order_date
         FROM orders
         WHERE uid = ?
         ORDER BY order_date DESC, order_id DESC"
    );

    if ($stmt) {
        $stmt->bind_param("i", $userId);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result) {
                $orders = $result;
            }
        } else {
            $pageError = "Unable to load your orders right now.";
        }
        $stmt->close();
    } else {
        $pageError = "Unable to prepare the orders query.";
    }
} else {
    $pageError = "Database connection is unavailable.";
}

$cartCount = isset($_SESSION["cart"]) && is_array($_SESSION["cart"]) ? count($_SESSION["cart"]) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <link rel="stylesheet" href="styleee.css">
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
        <li><a class="active" href="customer_order.php">My Orders</a></li>
        <li>
            <a href="mycart.php" class="cart-link">
                <i class="bi bi-cart3"></i>
                <?php if ($cartCount > 0): ?><span class="cart-count"><?php echo $cartCount; ?></span><?php endif; ?>
            </a>
        </li>
        <li>
            <?php if (isset($_SESSION["email"])) { ?>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            <?php } else { ?>
                <a href="login.html"><i class="bi bi-person-fill"></i> Login</a>
            <?php } ?>
        </li>
    </ul>
</header>

<div class="orders-wrapper">
    <h2>My Orders</h2>
    <p>Welcome back, <?php echo htmlspecialchars($userName); ?>. Here are your placed orders.</p>

    <?php if ($pageError !== null) { ?>
        <div class="orders-error"><?php echo htmlspecialchars($pageError); ?></div>
    <?php } elseif ($orders && $orders->num_rows === 0) { ?>
        <div class="orders-empty">
            <h4>No orders yet</h4>
            <p>You haven't placed any orders. Start shopping to see them here.</p>
            <a href="shop.php" class="btn">Browse Shop</a>
        </div>
    <?php } elseif ($orders) { ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()) {
                    $status = strtolower($order["order_status"]); ?>
                    <tr>
                        <td>#<?php echo (int)$order["order_id"]; ?></td>
                        <td><?php echo htmlspecialchars($order["order_date"]); ?></td>
                        <td>Rs <?php echo (int)$order["order_price"]; ?></td>
                        <td><span class="status-pill <?php echo $status; ?>"><?php echo ucfirst($status); ?></span></td>
                        <td><a href="customer_order_detail.php?order_id=<?php echo (int)$order["order_id"]; ?>" class="view-order-link">View</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</div>

<footer class="footer">
    <p>&copy; 2024. All Rights Reserved.</p>
</footer>
</body>
</html>
