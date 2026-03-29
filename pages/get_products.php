<?php
require "connect.php";

$featured_products = [];
$pageError = null;

if ($conn) {
    // Fetch 5 products (you can adjust LIMIT as needed)
    $stmt = $conn->prepare("SELECT pid, product_name, product_image, price 
                            FROM products 
                            ORDER BY pid DESC 
                            LIMIT 5");
    if ($stmt) {
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result) {
                $featured_products = $result->fetch_all(MYSQLI_ASSOC);
            }
        } else {
            $pageError = "Unable to load featured products right now.";
        }
        $stmt->close();
    } else {
        $pageError = "Unable to prepare featured products query.";
    }
} else {
    $pageError = "Database connection is unavailable.";
}

