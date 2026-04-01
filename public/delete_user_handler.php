<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Security: Prevent an admin from deleting their own account
    if ($id === $_SESSION['user_id']) {
        $_SESSION['message'] = "Error: You cannot delete your own account.";
        $_SESSION['message_type'] = "danger";
        header("Location: ../admin/manage_users.php");
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "User account deleted successfully.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error deleting user account.";
        $_SESSION['message_type'] = "danger";
    }
    $stmt->close();
    header("Location: ../admin/manage_users.php");
    exit();
}
?>