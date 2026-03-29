<?php
require "connect.php";

$summer_wear_products = [];
$pageError = null;

if ($conn) {
    $stmt = $conn->prepare("SELECT pid, product_name, product_image, price 
                            FROM products 
                            WHERE product_cat = 'summer_wear' 
                            ORDER BY pid DESC");
    if ($stmt) {
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result) {
                $summer_wear_products = $result->fetch_all(MYSQLI_ASSOC);
            }
        } else {
            $pageError = "Unable to load summer wear products right now.";
        }
        $stmt->close();
    } else {
        $pageError = "Unable to prepare summer wear products query.";
    }
} else {
    $pageError = "Database connection is unavailable.";
}
