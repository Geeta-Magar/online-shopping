<?php
include "./templates/top.php";
include "./templates/navbar.php";
include "./templates/sidebar.php";

session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}
?>

<div class="mx-auto" style="max-width:560px;">
    <form id="add-form" enctype="multipart/form-data" method="POST" action="actions/create_products.php">
        <!-- Feedback messages -->
        <?php if (isset($_GET["error"])): ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($_GET["error"], ENT_QUOTES, "UTF-8"); ?>
            </p>
        <?php elseif (isset($_GET["add_success"])): ?>
            <p style="color: green;">
                <?php echo htmlspecialchars($_GET["add_success"], ENT_QUOTES, "UTF-8"); ?>
            </p>
        <?php endif; ?>

        <div class="form-group mt-2">
            <label for="product-name">Product Name *</label>
            <input type="text" class="form-control" id="product-name" name="product_name" placeholder="Title" required>
        </div>

        <div class="form-group mt-2">
            <label for="product-category">Category *</label>
            <select class="form-control" id="product-category" name="product_category" required>
                <option value="">-- Select Category --</option>
                <option value="spring collection">Spring Collection</option>
                <option value="new_arrival">New Arrival</option>
                <option value="summer_wear">Summer Wear</option>
                <option value="trendy_dress">Trendy Dress</option>
                <option value="party_wear">Party Wear</option>
            </select>
        </div>

        <div class="form-group mt-2">
            <label for="product-price">Price (Rs) *</label>
            <input type="number" class="form-control" id="product-price" name="price" placeholder="Price" min="1" required>
        </div>

        <div class="form-group mt-2">
            <label for="product-description">Description</label>
            <textarea class="form-control" id="product-description" name="product_description" rows="3" placeholder="Enter product description"></textarea>
        </div>

        <div class="form-group mt-2">
            <label for="image">Product Image *</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
        </div>

        <div class="form-group mt-3">
            <button type="submit" name="add_product" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Add Product
            </button>
        </div>
    </form>
</div>

</div><!-- close admin-main -->

<?php include "./templates/footer.php"; ?>
