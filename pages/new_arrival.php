<?php
require "connect.php";

$new_arrival_products = [];
$pageError = null;

if ($conn) {
    $stmt = $conn->prepare("SELECT pid, product_name, product_image, price 
                            FROM products 
                            WHERE product_cat = 'new_arrival' 
                            ORDER BY pid DESC");
    if ($stmt) {
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result) {
                $new_arrival_products = $result->fetch_all(MYSQLI_ASSOC);
            }
        } else {
            $pageError = "Unable to load new arrival products right now.";
        }
        $stmt->close();
    } else {
        $pageError = "Unable to prepare new arrival products query.";
    }
} else {
    $pageError = "Database connection is unavailable.";
}
