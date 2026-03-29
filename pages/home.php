<?php
require "connect.php";
session_start();

// Cart count
$count = isset($_SESSION["cart"]) ? count($_SESSION["cart"]) : 0;

// Load featured products
$featured_products = [];
if ($conn) {
    $stmt = $conn->prepare("SELECT pid, product_name, product_image, price 
                            FROM products 
                            WHERE product_cat = 'spring collection' 
                            ORDER BY pid DESC LIMIT 4");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            $featured_products = $result->fetch_all(MYSQLI_ASSOC);
        }
        $stmt->close();
    }
}

// Load new arrivals
$new_arrival_products = [];
if ($conn) {
    $stmt = $conn->prepare("SELECT pid, product_name, product_image, price 
                            FROM products 
                            WHERE product_cat = 'new_arrival' 
                            ORDER BY pid DESC LIMIT 4");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            $new_arrival_products = $result->fetch_all(MYSQLI_ASSOC);
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="styleee.css">
</head>
<body>

<header id="header">
    <a href="home.php" class="nav-logo">
        <img src="../images/l3.png" alt="Royal Butterfly">
    </a>
    <ul id="navbar">
        <li><a class="active" href="home.php">Home</a></li>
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

<section id="hero">
    <h4>Escape The Ordinary</h4>
    <h2>Comfy Dresses To Try</h2>
    <h1>This Season.</h1>
    <p>Get up to 30% OFF on New Arrivals</p>
    <button><a href="shop.php">SHOP NOW</a></button>
</section>

<section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p style="font-size: 18px;">Spring Collection</p>
    <div class="pro-container">
        <?php if (!empty($featured_products)) {
            foreach ($featured_products as $row) { ?>
                <div class="pro">
                    <form action="manage_cart.php" method="POST">
                        <a href="product_view.php?product_id=<?php echo $row["pid"]; ?>">
                            <img src="../images/<?php echo htmlspecialchars($row["product_image"]); ?>" style="width:65%;">
                        </a>
                        <div class="des">
                            <h5><?php echo htmlspecialchars($row["product_name"]); ?></h5>
                            <div class="star">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <h4>Rs <?php echo (int)$row["price"]; ?></h4>
                        </div>
                        <button type="submit" name="Add_to_Cart"><i class="bi bi-cart2 cart"></i></button>
                        <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($row["product_name"]); ?>">
                        <input type="hidden" name="Price" value="<?php echo (int)$row["price"]; ?>">
                        <input type="hidden" name="item_image" value="../images/<?php echo htmlspecialchars($row["product_image"]); ?>">
                    </form>
                </div>
        <?php } } else { echo "<p>No featured products available.</p>"; } ?>
    </div>
</section>

<section id="product1" class="section-p1">
    <h2>New Arrivals</h2>
    <p style="font-size: 18px;">New Modern Collection</p>
    <div class="pro-container">
        <?php if (!empty($new_arrival_products)) {
            foreach ($new_arrival_products as $row) { ?>
                <div class="pro">
                    <form action="manage_cart.php" method="POST">
                        <a href="product_view.php?product_id=<?php echo $row["pid"]; ?>">
                            <img src="../images/<?php echo htmlspecialchars($row["product_image"]); ?>" style="width:80%;">
                        </a>
                        <div class="des">
                            <h5><?php echo htmlspecialchars($row["product_name"]); ?></h5>
                            <div class="star">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <h4>Rs <?php echo (int)$row["price"]; ?></h4>
                        </div>
                        <button type="submit" name="Add_to_Cart"><i class="bi bi-cart2 cart"></i></button>
                        <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($row["product_name"]); ?>">
                        <input type="hidden" name="Price" value="<?php echo (int)$row["price"]; ?>">
                        <input type="hidden" name="item_image" value="../images/<?php echo htmlspecialchars($row["product_image"]); ?>">
                    </form>
                </div>
        <?php } } else { echo "<p>No new arrivals available.</p>"; } ?>
    </div>
</section>

<section id="holder">
    <div class="box">
        <h2>Party Wear</h2>
        <h3>Limited Products</h3>
    </div>
    <div class="box box1">
        <h2>Trendy Dress</h2>
        <h3>Seasonal Collection</h3>
    </div>
</section>

<?php include "footer.html"; ?>

</body>
</html>
