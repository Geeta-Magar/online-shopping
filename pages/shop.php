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

<!-- Summer Wear Section -->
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

<!-- Trendy Dress Section -->
<section id="product1" class="section-p1">
    <h2>Trendy Dress</h2>
    <p style="font-size: 18px;">Seasonal Collection</p>
    <div class="pro-container">

        <!-- Product cards -->
        <div class="pro">
            <a href="product_view.php?product_id=13"><img src="../images/d8.jpg" style="width:70%;"></a>
            <div class="des"><h5>Crop Laces Top</h5><h4>Rs 1000</h4></div>
            <form action="manage_cart.php" method="POST">
                <button type="submit" name="Add_to_Cart"><i class="bi bi-cart2 cart"></i></button>
                <input type="hidden" name="item_name" value="Crop Laces Top" />
                <input type="hidden" name="Price" value="1000" />
                <input type="hidden" name="item_image" value="../images/d8.jpg" />
            </form>
        </div>

        <div class="pro">
            <a href="product_view.php?product_id=14"><img src="../images/hoodie.jpg" style="width:92%;"></a>
            <div class="des"><h5>Hoodie</h5><h4>Rs 2500</h4></div>
            <form action="manage_cart.php" method="POST">
                <button type="submit" name="Add_to_Cart"><i class="bi bi-cart2 cart"></i></button>
                <input type="hidden" name="item_name" value="Hoodie" />
                <input type="hidden" name="Price" value="2500" />
                <input type="hidden" name="item_image" value="../images/hoodie.jpg" />
            </form>
        </div>

        <div class="pro">
            <a href="product_view.php?product_id=15"><img src="../images/a2.jpg" style="width:70%;"></a>
            <div class="des"><h5>Suspender Skirt</h5><h4>Rs 1500</h4></div>
            <form action="manage_cart.php" method="POST">
                <button type="submit" name="Add_to_Cart"><i class="bi bi-cart2 cart"></i></button>
                <input type="hidden" name="item_name" value="Suspender Skirt" />
                <input type="hidden" name="Price" value="1500" />
                <input type="hidden" name="item_image" value="../images/a2.jpg" />
            </form>
        </div>

        <div class="pro">
            <a href="product_view.php?product_id=16"><img src="../images/a3.jpg" style="width:73%;"></a>
            <div class="des"><h5>Crop Jacket</h5><h4>Rs 2500</h4></div>
            <form action="manage_cart.php" method="POST">
                <button type="submit" name="Add_to_Cart"><i class="bi bi-cart2 cart"></i></button>
                <input type="hidden" name="item_name" value="Crop Jacket" />
                <input type="hidden" name="Price" value="2500" />
                <input type="hidden" name="item_image" value="../images/a3.jpg" />
            </form>
        </div>

        <div class="pro">
            <a href="product_view.php?product_id=17"><img src="../images/a4.jpg" style="width:88%;"></a>
            <div class="des"><h5>T-shirt</h5><h4>Rs 1500</h4></div>
            <form action="manage_cart.php" method="POST">
                <button type="submit" name="Add_to_Cart"><i class="bi bi-cart2 cart"></i></button>
                <input type="hidden" name="item_name" value="T-shirt" />
                <input type="hidden" name="Price" value="1500" />
                <input type="hidden" name="item_image" value="../images/a4.jpg" />
            </form>
        </div>
</section>
    <footer class="footer">
        <div class="container">
            <p>Copyright &copy 2024. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>