<?php
session_start();
require "connect.php";

// Ensure user is logged in
if (!isset($_SESSION["email"])) {
    header("Location: login.html");
    exit();
}

// Ensure form was submitted
if (!isset($_POST["order-btn"])) {
    header("Location: checkout.php");
    exit();
}

// Ensure cart is not empty
if (empty($_SESSION["cart"])) {
    echo "<script>alert('Your cart is empty.'); window.location.href='mycart.php';</script>";
    exit();
}

// Validate inputs
$name    = trim($_POST["name"] ?? "");
$phone   = trim($_POST["phone"] ?? "");
$email   = trim($_POST["email"] ?? "");
$address = trim($_POST["address"] ?? "");
$payment = $_POST["payment"] ?? "";

if ($name === "" || $phone === "" || $email === "" || $address === "" || $payment === "") {
    echo "<script>alert('All fields are required.'); window.location.href='checkout.php';</script>";
    exit();
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    echo "<script>alert('Phone number must be 10 digits.'); window.location.href='checkout.php';</script>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Invalid email address.'); window.location.href='checkout.php';</script>";
    exit();
}

// Get logged-in user
$userEmail = $_SESSION["email"];
$userQuery = mysqli_query($conn, "SELECT id FROM users WHERE email='$userEmail' LIMIT 1");
$user = mysqli_fetch_assoc($userQuery);

if (!$user) {
    echo "<script>alert('User not found. Please login again.'); window.location.href='login.html';</script>";
    exit();
}

$user_id = (int)$user["id"];
$order_date = date("Y-m-d H:i:s");
$order_status = "pending";

// Calculate order total
$order_price = $_SESSION["gTotal"] ?? 0;
if ($order_price <= 0) {
    foreach ($_SESSION["cart"] as $item) {
        $order_price += ((int)$item["Price"]) * ((int)$item["Quantity"]);
    }
}

// Insert order
$orderSql = "INSERT INTO orders (uid, name, u_phone, email, user_address, order_price, order_status, order_date) 
             VALUES ('$user_id', '$name', '$phone', '$email', '$address', '$order_price', '$order_status', '$order_date')";
if (mysqli_query($conn, $orderSql)) {
    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach ($_SESSION["cart"] as $item) {
        $pname   = $item["item_name"];
        $pimage  = $item["item_image"];
        $pprice  = (int)$item["Price"];
        $pqty    = (int)$item["Quantity"];

        $itemSql = "INSERT INTO order_items (order_id, product_name, product_image, price, quantity, uid, order_date) 
                    VALUES ('$order_id', '$pname', '$pimage', '$pprice', '$pqty', '$user_id', '$order_date')";
        mysqli_query($conn, $itemSql);
    }

    // Clear cart
    unset($_SESSION["cart"]);
    $_SESSION["order_id"] = $order_id;
    $_SESSION["gTotal"] = $order_price;

    header("Location: payment.php?order_status=" . urlencode("Your order has been placed successfully"));
    exit();
} else {
    echo "<script>alert('Unable to place order. Please try again.'); window.location.href='checkout.php';</script>";
    exit();
}
?>
