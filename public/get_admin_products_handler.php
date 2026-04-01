<?php
ob_start();
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

// Security Check
if (!is_admin()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// "ID Opposite" Fix: Use ORDER BY id DESC to show Newest first, or ASC for Oldest first.
// I am using DESC here so Newest added products appear at the top.
$sql = "SELECT p.*, c.name as category_name 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id";

$conditions = [];
if (!empty($search)) {
    $conditions[] = "p.name LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if ($category > 0) {
    $conditions[] = "p.category_id = $category";
}

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(' AND ', $conditions);
}

$sql .= " ORDER BY p.id DESC"; // Change to ASC if you want #1 at the top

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