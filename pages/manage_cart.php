<?php
session_start();

// ✅ Require login before accessing cart
if (!isset($_SESSION["user_logged_in"]) || $_SESSION["user_logged_in"] !== true) {
    echo "<script>
        alert('Please login first to access your cart.');
        window.location.href = 'login.html';
    </script>";
    exit();
}

function sync_user_cart(): void {
    if (isset($_SESSION["user_id"]) && is_array($_SESSION["cart"] ?? null)) {
        $_SESSION["user_carts"][(string) $_SESSION["user_id"]] = array_values($_SESSION["cart"]);
    }
}

function redirect_with_alert(string $message, string $page): void {
    echo "<script>
        alert(" . json_encode($message) . ");
        window.location.href = " . json_encode($page) . ";
    </script>";
    exit();
}

// Add to Cart
if (isset($_POST["Add_to_Cart"])) {
    $itemName  = trim($_POST["item_name"] ?? "");
    $price     = (int) ($_POST["Price"] ?? 0);
    $itemImage = trim($_POST["item_image"] ?? "");

    if ($itemName === "" || $price <= 0 || $itemImage === "") {
        redirect_with_alert("Invalid product details.", "shop.php");
    }

    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }

    $existingItems = array_column($_SESSION["cart"], "item_name");
    if (in_array($itemName, $existingItems, true)) {
        redirect_with_alert("Item already in cart.", "shop.php");
    }

    $_SESSION["cart"][] = [
        "item_name"  => $itemName,
        "Price"      => $price,
        "Quantity"   => 1,
        "item_image" => $itemImage,
    ];

    sync_user_cart();
    redirect_with_alert("Item added to cart.", "mycart.php");
}

// Remove item
if (isset($_POST["Remove_item"])) {
    foreach ($_SESSION["cart"] as $key => $value) {
        if (($value["item_name"] ?? "") === ($_POST["item_name"] ?? "")) {
            unset($_SESSION["cart"][$key]);
            $_SESSION["cart"] = array_values($_SESSION["cart"]);
            break;
        }
    }
    sync_user_cart();
    redirect_with_alert("Item removed from cart.", "mycart.php");
}

// Modify quantity
if (isset($_POST["Mod_Quantity"])) {
    $newQuantity = max(1, min(10, (int) $_POST["Mod_Quantity"]));
    foreach ($_SESSION["cart"] as $key => $value) {
        if (($value["item_name"] ?? "") === ($_POST["item_name"] ?? "")) {
            $_SESSION["cart"][$key]["Quantity"] = $newQuantity;
            break;
        }
    }
    sync_user_cart();
    header("Location: mycart.php");
    exit();
}

header("Location: shop.php");
exit();
?>
