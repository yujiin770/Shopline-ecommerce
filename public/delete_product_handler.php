<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if (isset($_GET['id'])) {
$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
$_SESSION['message'] = "Product deleted successfully!";
$_SESSION['message_type'] = "success";
} else {
$_SESSION['message'] = "Error deleting product.";
$_SESSION['message_type'] = "danger";
}
$stmt->close();
header("Location: ../admin/manage_products.php");
exit();
}
?>