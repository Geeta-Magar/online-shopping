<?php
require "connect.php";
session_start();

$product_id = isset($_GET["product_id"]) ? (int)$_GET["product_id"] : 0;
$product = null;
$page_error = null;

if ($product_id <= 0) {
    $page_error = "Invalid product ID.";
} elseif (!$conn) {
    $page_error = "Database connection is unavailable.";
} else {
    $stmt = $conn->prepare("SELECT pid, product_name, product_image, product_cat, price, description 
                            FROM products 
                            WHERE pid = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $product_id);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result && $result->num_rows > 0) {
                $product = $result->fetch_assoc();
            } else {
                $page_error = "Product not found.";
            }
        } else {
            $page_error = "Unable to load this product right now.";
        }
        $stmt->close();
    } else {
        $page_error = "Unable to prepare the product query.";
    }
}

$count = isset($_SESSION["cart"]) ? count($_SESSION["cart"]) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product ? htmlspecialchars($product["product_name"]) . " — " : ""; ?>Product Details</title>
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
        <?php if (isset($_SESSION["email"])): ?>
            <li><a href="customer_order.php">My Orders</a></li>
        <?php endif; ?>
        <li>
            <a href="mycart.php" class="cart-link">
                <i class="bi bi-cart3"></i>
                <?php if ($count > 0): ?>
                    <span class="cart-count"><?php echo $count; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <?php if (isset($_SESSION["email"])): ?>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            <?php else: ?>
                <a href="login.html"><i class="bi bi-person-fill"></i> Login</a>
            <?php endif; ?>
        </li>
    </ul>
</header>

<div class="product-page">
    <a href="shop.php" class="back-btn"><i class="bi bi-arrow-left"></i> Back to Shop</a>

    <?php if ($page_error !== null): ?>
        <div class="product-error">
            <i class="bi bi-exclamation-circle"></i>
            <h3>Oops!</h3>
            <p><?php echo htmlspecialchars($page_error); ?></p>
            <a href="shop.php" class="add-cart-btn">Browse Shop</a>
        </div>
    <?php elseif ($product !== null): ?>
        <div class="product-layout">
            <div class="product-image-col">
                <img src="../images/<?php echo htmlspecialchars($product["product_image"]); ?>" 
                     alt="<?php echo htmlspecialchars($product["product_name"]); ?>">
            </div>
            <div class="product-details-col">
                <?php if (!empty($product["product_cat"])): ?>
                    <div class="product-category"><?php echo htmlspecialchars($product["product_cat"]); ?></div>
                <?php endif; ?>
                <h1 class="product-name"><?php echo htmlspecialchars($product["product_name"]); ?></h1>
                <div class="product-price">Rs <?php echo (int)$product["price"]; ?></div>
                <?php if (!empty($product["description"])): ?>
                    <p class="product-description"><?php echo htmlspecialchars($product["description"]); ?></p>
                <?php endif; ?>
                <form action="manage_cart.php" method="POST">
                    <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($product["product_name"]); ?>">
                    <input type="hidden" name="Price" value="<?php echo (int)$product["price"]; ?>">
                    <input type="hidden" name="item_image" value="../images/<?php echo htmlspecialchars($product["product_image"]); ?>">
                    <button type="submit" name="Add_to_Cart" class="add-cart-btn">
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<footer class="footer">
    <p>&copy; 2024. All Rights Reserved.</p>
</footer>

</body>
</html>
