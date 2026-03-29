<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION["email"])) {
    header("Location: login.html");
    exit();
}

// Redirect if cart is empty
if (empty($_SESSION["cart"])) {
    header("Location: mycart.php");
    exit();
}

// Calculate grand total
$grandTotal = 0;
foreach ($_SESSION["cart"] as $item) {
    $price = isset($item["Price"]) ? (int)$item["Price"] : 0;
    $quantity = isset($item["Quantity"]) ? (int)$item["Quantity"] : 0;
    $grandTotal += $price * $quantity;
}
$_SESSION["gTotal"] = $grandTotal;

// Prefill user info if available
$name  = $_SESSION["name"]  ?? "";
$email = $_SESSION["email"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="styleee.css">
    <style>
        h2 { text-align: center; margin-top: 20px; }
        .checkout-container { width: 40%; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        .form-group { margin: 15px 0; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid gray; border-radius: 8px; }
        .btn-container { margin-top: 20px; text-align: right; }
        .btn { background: #b67352; color: #fff; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; }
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
        <li><a href="mycart.php"><i class="bi bi-cart3"></i></a></li>
        <?php if (isset($_SESSION["email"])) { ?>
            <li><a href="customer_order.php">My Orders</a></li>
            <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        <?php } else { ?>
            <li><a href="login.html"><i class="bi bi-person-fill"></i> Login</a></li>
        <?php } ?>
    </ul>
</header>

<section>
    <h2>Checkout</h2>
    <div class="checkout-container">
        <form method="post" action="place_order.php" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" placeholder="98xxxxxxxx" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" placeholder="Address" required>
            </div>
            <div class="form-group">
                <label>Payment Method</label><br>
                <input type="radio" name="payment" value="Cash on Delivery" required> Cash on Delivery
            </div>
            <div class="btn-container">
                <h4>Grand Total: Rs <?php echo $grandTotal; ?></h4>
                <button type="submit" name="order-btn" class="btn">Place Order</button>
            </div>
        </form>
    </div>
</section>

<script>
function validateForm() {
    var phone = document.querySelector("input[name='phone']").value.trim();
    if (phone.length !== 10 || isNaN(phone)) {
        alert("Phone number should be exactly 10 digits.");
        return false;
    }
    return true;
}
</script>

<footer class="footer">
    <div class="container">
        <p>Copyright &copy; 2024. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
