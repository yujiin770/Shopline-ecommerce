<?php

require_once __DIR__ . '/../includes/functions.php';
require_login(); // Ensure the user is logged in

// Check if an ID was provided in the URL
if (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];

    // Use array_key_exists() to robustly check if the item is in the cart
    if (isset($_SESSION['cart']) && array_key_exists($product_id, $_SESSION['cart'])) {
        
        // Remove the item from the cart array
        unset($_SESSION['cart'][$product_id]);

        // Set a success message to be displayed on the cart page
        $_SESSION['message'] = "Item removed from cart.";
        $_SESSION['message_type'] = "success";
    }
}

// Always redirect back to the cart page
header("Location: ../customer/cart.php");
exit();
?>