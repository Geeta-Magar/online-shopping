<?php
session_start();

// Ensure only admins can access
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../admin_login.php");
    exit();
}

require "../../pages/connect.php";

if (!$conn) {
    header("Location: ../products.php?add_error=Database connection unavailable");
    exit();
}

// Only allow POST with add_product
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["add_product"])) {
    header("Location: ../add_products.php?error=Invalid request");
    exit();
}

// Collect inputs
$product_name        = trim($_POST["product_name"] ?? "");
$product_category    = trim($_POST["product_category"] ?? "");
$product_price       = (int)($_POST["price"] ?? 0);
$product_description = trim($_POST["product_description"] ?? "");

// Validate required fields
if ($product_name === "" || $product_category === "" || $product_price <= 0) {
    header("Location: ../add_products.php?error=Please fill all required fields");
    exit();
}

// Validate image upload
if (!isset($_FILES["image"]) || !is_uploaded_file($_FILES["image"]["tmp_name"])) {
    header("Location: ../add_products.php?error=Please upload a valid image");
    exit();
}

$product_image  = $_FILES["image"]["tmp_name"];
$original_name  = $_FILES["image"]["name"] ?? "";
$extension      = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
if ($extension === "") $extension = "jpeg";

// Safe image name
$safe_name   = preg_replace("/[^a-zA-Z0-9_-]/", "_", strtolower($product_name));
$image_name  = $safe_name . "_" . time() . "." . $extension;
$image_path  = "../../images/" . $image_name;

// Move uploaded file
if (!move_uploaded_file($product_image, $image_path)) {
    header("Location: ../products.php?add_error=Unable to upload image");
    exit();
}

// Insert product
$stmt = $conn->prepare(
    "INSERT INTO products (product_name, product_cat, price, description, product_image) 
     VALUES (?, ?, ?, ?, ?)"
);

if (!$stmt) {
    header("Location: ../products.php?add_error=Unable to prepare product insert");
    exit();
}

$stmt->bind_param("ssiss", $product_name, $product_category, $product_price, $product_description, $image_name);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../products.php?add_success=Product added successfully");
    exit();
}

$errorMessage = $stmt->error;
$stmt->close();
header("Location: ../products.php?add_error=" . urlencode("Error: $errorMessage"));
exit();
?>
