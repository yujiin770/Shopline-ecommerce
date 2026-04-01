<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_login(); // Ensure user is logged in

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- 1. ROBUST VALIDATION ---
    $errors = [];

    // Check if the cart is empty
    if (empty($_SESSION['checkout_cart'])) {
        $errors[] = "Your shopping cart is empty. You cannot place an order.";
    }

    // Check if shipping details are filled
    if (empty(trim($_POST['full_name']))) {
        $errors[] = "Full Name is a required field.";
    }
    if (empty(trim($_POST['contact_number']))) {
        $errors[] = "Contact Number is a required field.";
    }
    if (empty(trim($_POST['shipping_address']))) {
        $errors[] = "Shipping Address is a required field.";
    }
    
    // === THIS IS THE CRITICAL FIX ===
    // Check if a payment method was selected
    if (empty($_POST['payment_method'])) {
        $errors[] = "You must select a payment method.";
    }
    // === END OF FIX ===

    // If there are any validation errors, store them and the user's input, then redirect back.
    if (!empty($errors)) {
        $_SESSION['checkout_errors'] = $errors;
        $_SESSION['old_input'] = $_POST; // Save the user's input
        header("Location: ../customer/checkout.php");
        exit();
    }

    // --- If validation passes, proceed ---
    $user_id = $_SESSION['user_id'];
    $shipping_address = trim($_POST['full_name']) . "\n" . trim($_POST['contact_number']) . "\n" . trim($_POST['shipping_address']);
    $payment_method = $_POST['payment_method'];

    // --- 2. RECALCULATE TOTAL AND CHECK STOCK ON SERVER ---
    $total_price = 0;
    $product_ids = array_keys($_SESSION['checkout_cart']);
    if (empty($product_ids)) { // Double-check cart isn't empty after initial validation
        $_SESSION['checkout_errors'] = ["An unexpected error occurred. Your cart appears empty."];
        header("Location: ../customer/checkout.php");
        exit();
    }
    $ids_string = implode(',', array_fill(0, count($product_ids), '?'));
    $stmt_prices = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($ids_string)");
    $stmt_prices->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
    $stmt_prices->execute();
    $result_prices = $stmt_prices->get_result();
    $product_data = [];
    while ($row = $result_prices->fetch_assoc()) {
        if ($row['stock'] < $_SESSION['checkout_cart'][$row['id']]) {
            $_SESSION['checkout_errors'] = ["Sorry, the product '{$row['name']}' is out of stock for the quantity you requested. Please update your cart."];
            header("Location: ../customer/cart.php"); // Send to cart page for this specific error
            exit();
        }
        $product_data[$row['id']] = $row;
        $total_price += $row['price'] * $_SESSION['checkout_cart'][$row['id']];
    }
    $stmt_prices->close();


    // --- 3. DATABASE TRANSACTION ---
    $conn->begin_transaction();
    try {
        $stmt_order = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_method, status) VALUES (?, ?, ?, ?, 'Pending')");
        $stmt_order->bind_param("idss", $user_id, $total_price, $shipping_address, $payment_method);
        $stmt_order->execute();
        $order_id = $conn->insert_id;
        $stmt_order->close();

        $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

        foreach ($_SESSION['checkout_cart'] as $product_id => $quantity) {
            $price = $product_data[$product_id]['price'];
            $stmt_items->bind_param("iiid", $order_id, $product_id, $quantity, $price);
            $stmt_items->execute();

            $stmt_stock->bind_param("ii", $quantity, $product_id);
            $stmt_stock->execute();
        }
        $stmt_items->close();
        $stmt_stock->close();

        $conn->commit();

        // --- 4. SUCCESS ---
        foreach (array_keys($_SESSION['checkout_cart']) as $id) {
    unset($_SESSION['cart'][$id]);
}
unset($_SESSION['checkout_cart'], $_SESSION['old_input']);

// Store order ID AND payment method for the success page
$_SESSION['latest_order_id'] = $order_id;
$_SESSION['latest_payment_method'] = $payment_method; // THIS IS THE NEW LINE YOU NEED TO ADD

// Redirect to a success page
header("Location: ../customer/order_success.php");
exit();

    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        $_SESSION['checkout_errors'] = ["A server error occurred while placing your order. Please try again."];
        $_SESSION['old_input'] = $_POST;
        header("Location: ../customer/checkout.php");
        exit();
    }
}
?>