<?php
require "connect.php";

$all_products = [];
$pageError = null;

if ($conn) {
    $stmt = $conn->prepare("SELECT pid, product_name, product_image, price FROM products ORDER BY pid DESC");
    if ($stmt) {
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result) {
                $all_products = $result->fetch_all(MYSQLI_ASSOC);
            }
        } else {
            $pageError = "Unable to load products right now.";
        }
        $stmt->close();
    } else {
        $pageError = "Unable to prepare product query.";
    }
} else {
    $pageError = "Database connection is unavailable.";
}

