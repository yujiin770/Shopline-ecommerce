<?php
// Use a robust, absolute path for file inclusion
require_once __DIR__ . '/../includes/functions.php';

// This script only works for logged-in users.
// require_login() will handle the session start and security check.
require_login();

// Set the response header to indicate we are sending JSON data
header('Content-Type: application/json');

// Prepare a default response array
$response = [
    'success' => false,
    'message' => 'Invalid request. Please try again.',
    'cart_count' => 0
];

// Calculate the current cart count before any changes
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $response['cart_count'] += $qty;
    }
}

// Check if the request is a POST and has the required product_id
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Sanitize quantity
    if ($quantity < 1) {
        $quantity = 1;
    }

    // Initialize cart in session if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // If product is already in the cart, add to its quantity
    if (array_key_exists($product_id, $_SESSION['cart'])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        // Otherwise, add the new product to the cart
        $_SESSION['cart'][$product_id] = $quantity;
    }

    // After updating, recalculate the total number of items in the cart
    $total_items = 0;
    foreach ($_SESSION['cart'] as $qty) {
        $total_items += $qty;
    }

    // Update the response with success status and the new data
    $response['success'] = true;
    $response['message'] = 'Item successfully added to your cart!';
    $response['cart_count'] = $total_items;

} else {
    // If the request is invalid, update the message
    $response['message'] = 'Error: No product was specified.';
}

// Encode the PHP array into a JSON string and send it back to the JavaScript
echo json_encode($response);
exit();
?>