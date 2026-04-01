<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = __DIR__ . "/../assets/img/products/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, category_id=?, image_url=? WHERE id=?");
        $stmt->bind_param("ssdiisi", $name, $description, $price, $stock, $category_id, $image_name, $id);
    } else {
        // Update without changing the image
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, category_id=? WHERE id=?");
        $stmt->bind_param("ssdiis", $name, $description, $price, $stock, $category_id, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['message'] = "Product updated successfully!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error updating product.";
        $_SESSION['message_type'] = "danger";
    }
    $stmt->close();
    header("Location: ../admin/manage_products.php");
    exit();
}
?>