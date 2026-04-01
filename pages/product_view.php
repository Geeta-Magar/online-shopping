<?php
require "connect.php";
session_start();

$product_id = isset($_GET["product_id"]) ? (int)$_GET["product_id"] : 0;
$product = null;

if ($product_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE pid=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Product View</title>

    <!-- IMPORTANT -->
    <link rel="stylesheet" href="styleee.css">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

<header id="header">
    <a href="home.php" class="nav-logo">
        <img src="../images/l3.png">
    </a>

    <ul id="navbar">
        <li><a href="home.php">Home</a></li>
        <li><a href="shop.php">Shop</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</header>

<div class="product-container">

    <a href="shop.php" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Shop
    </a>

    <?php if ($product): ?>

    <div class="product-box">

        <!-- IMAGE -->
        <div class="left">
            <img src="../images/<?php echo $product['product_image']; ?>">
        </div>

        <!-- DETAILS -->
        <div class="right">

            <h1><?php echo $product['product_name']; ?></h1>

            <h2 class="price">Rs <?php echo $product['price']; ?></h2>

            <p><?php echo $product['description']; ?></p>

            <form action="manage_cart.php" method="POST">
                <input type="hidden" name="item_name" value="<?php echo $product['product_name']; ?>">
                <input type="hidden" name="Price" value="<?php echo $product['price']; ?>">
                <input type="hidden" name="item_image" value="../images/<?php echo $product['product_image']; ?>">

                <button name="Add_to_Cart">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                </button>
            </form>

        </div>

    </div>

    <?php else: ?>
        <h2 style="text-align:center;">Product not found</h2>
    <?php endif; ?>

</div>

</body>
</html>