<?php
require "connect.php";

$trendy_products = [];
$pageError = null;

if ($conn) {
    $stmt = $conn->prepare("SELECT pid, product_name, product_image, price 
                            FROM products 
                            WHERE product_cat = 'trendy_dress' 
                            ORDER BY pid DESC");
    if ($stmt) {
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result) {
                $trendy_products = $result->fetch_all(MYSQLI_ASSOC);
            }
        } else {
            $pageError = "Unable to load trendy products right now.";
        }
        $stmt->close();
    } else {
        $pageError = "Unable to prepare trendy products query.";
    }
} else {
    $pageError = "Database connection is unavailable.";
}
