<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shop</title>
    <link rel="stylesheet" href="shop_style.css">
</head>
<body>
<header id="header">
    <a href="home.php" class="nav-logo">
        <img src="../images/l3.png" alt="Royal Butterfly">
    </a>
    <ul id="navbar">
        <li><a href="home.php">Home</a></li>
        <li><a class="active" href="shop.php">Shop</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li>
            <?php $count = isset($_SESSION["cart"]) ? count($_SESSION["cart"]) : 0; ?>
            <a href="mycart.php" class="cart-link">
                <i class="bi bi-cart3"></i>
                <?php if ($count > 0): ?>
                    <span class="cart-count"><?php echo $count; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <?php if (isset($_SESSION["email"])) { ?>
                <a href="customer_order.php">My Orders</a>
            <?php } ?>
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

<section id="hero">
    <h1>Our Shop</h1>
    <p class="content">Explore your fashion</p>
</section>

<section id="product1" class="section-p1">
    <h2>Summer Wear</h2>
    <p style="font-size: 18px;">Seasonal Collection</p>
    <div class="pro-container">
        <?php include "summer_wear.php"; ?>
        <?php if (!empty($summer_wear_products)) {
            foreach ($summer_wear_products as $row) { ?>
                <div class="pro">
                    <form action="manage_cart.php" method="POST">
                        <a href="product_view.php?product_id=<?php echo $row["pid"]; ?>">
                            <img src="../images/<?php echo htmlspecialchars($row["product_image"]); ?>" style="width: 70%;">
                        </a>
                        <div class="des">
                            <h5><?php echo htmlspecialchars($row["product_name"]); ?></h5>
                            <h4>Rs <?php echo (int)$row["price"]; ?></h4>
                        </div>
                        <button type="submit" name="Add_to_Cart">
                            <i class="bi bi-cart2 cart"></i>
                        </button>
                        <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($row["product_name"]); ?>" />
                        <input type="hidden" name="Price" value="<?php echo (int)$row["price"]; ?>" />
                        <input type="hidden" name="item_image" value="../images/<?php echo htmlspecialchars($row["product_image"]); ?>" />
                    </form>
                </div>
        <?php } } else { echo "<p>No summer wear products available.</p>"; } ?>
    </div>
</section>
</body>
</html>
