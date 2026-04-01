<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $image_name = '';

    // Image Upload Handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = __DIR__ . "/../assets/img/products/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, category_id, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiis", $name, $description, $price, $stock, $category_id, $image_name);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Product added successfully!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error adding product.";
        $_SESSION['message_type'] = "danger";
    }
    $stmt->close();
    header("Location: ../admin/manage_products.php");
    exit();
}
?>