<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_login();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'], $_POST['ref_number'])) {
    $order_id = (int)$_POST['order_id'];
    $ref_number = trim($_POST['ref_number']);
    $user_id = $_SESSION['user_id'];

    // Prepare to update the order. The WHERE clause ensures a user can only update THEIR OWN order.
    $stmt = $conn->prepare("UPDATE orders SET payment_ref_number = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $ref_number, $order_id, $user_id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Your payment reference number for Order #{$order_id} has been submitted.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "There was an error submitting your reference number.";
        $_SESSION['message_type'] = "danger";
    }
    $stmt->close();
    
    // Redirect to the My Orders page
    header("Location: ../customer/my_orders.php");
    exit();
}
?>