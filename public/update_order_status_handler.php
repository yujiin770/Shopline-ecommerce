<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];
    
    // Validate the status to prevent arbitrary values being inserted
    $allowed_statuses = ['Pending', 'Packed', 'Shipped', 'Delivered', 'Cancelled'];
    if (in_array($new_status, $allowed_statuses)) {
        
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Order #{$order_id} status updated to '{$new_status}'.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error updating order status.";
            $_SESSION['message_type'] = "danger";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Invalid status selected.";
        $_SESSION['message_type'] = "danger";
    }

    // Redirect back to the main orders list
    header("Location: ../admin/manage_orders.php");
    exit();
}
?>