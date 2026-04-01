<?php
// We need the database connection to check stock
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login(); // Ensure the user is logged in

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'], $_POST['action'])) {
    
    $product_id = (int)$_POST['product_id'];
    $action = $_POST['action'];

    // Check that the item is actually in the cart before trying to update it
    if (isset($_SESSION['cart']) && array_key_exists($product_id, $_SESSION['cart'])) {
        
        if ($action == 'increase') {
            // === SERVER-SIDE STOCK VALIDATION ===
            
            // 1. Get the current stock from the database for this product
            $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();

            // 2. Only increase quantity if the current quantity in the cart is LESS than the available stock
            if ($product && $_SESSION['cart'][$product_id] < $product['stock']) {
                $_SESSION['cart'][$product_id]++;
            } else {
                // If stock limit is reached, set a warning message to show the user
                $_SESSION['message'] = "Cannot add more. Maximum stock has been reached for this item.";
                $_SESSION['message_type'] = "warning";
            }
            // === END OF VALIDATION ===

        } elseif ($action == 'decrease') {
            // Decrease quantity, but not below 1
            $_SESSION['cart'][$product_id]--;
            // If quantity drops to 0 or less, remove the item completely
            if ($_SESSION['cart'][$product_id] <= 0) {
                unset($_SESSION['cart'][$product_id]);
            }
        }
    }
}

// Always redirect back to the cart page to show the changes
header("Location: ../customer/cart.php");
exit();
?>