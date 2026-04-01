<?php
ob_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json');

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$sql = "SELECT p.id, p.name, p.price, p.image_url, c.name as category_name 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id WHERE p.stock > 0";

if (!empty($search)) {
    $sql .= " AND p.name LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if ($category > 0) {
    $sql .= " AND p.category_id = $category";
}
$sql .= " ORDER BY p.name ASC";

$result = $conn->query($sql);
$products = [];

while ($row = $result->fetch_assoc()) {
    $row['image_url'] = !empty($row['image_url']) ? "../assets/img/products/" . $row['image_url'] : "../assets/img/watch_placeholder.png";
    $row['price_formatted'] = number_format($row['price'], 2);
    $products[] = $row;
}

while (ob_get_level()) ob_end_clean(); 
echo json_encode($products);
exit;