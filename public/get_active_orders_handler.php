<?php
ob_start();
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!is_admin()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status = isset($_GET['status']) ? trim($_GET['status']) : '';
$start_date = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
$end_date = isset($_GET['end_date']) ? trim($_GET['end_date']) : '';

$sql = "SELECT o.id, o.created_at, o.total_amount, o.status, o.payment_ref_number, u.full_name 
        FROM orders o
        JOIN users u ON o.user_id = u.id";

$conditions = ["o.status IN ('Pending', 'Packed', 'Shipped')"];

if (!empty($search)) {
    $conditions[] = "u.full_name LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if (!empty($status)) {
    $conditions[] = "o.status = '" . $conn->real_escape_string($status) . "'";
}
if (!empty($start_date)) {
    $conditions[] = "DATE(o.created_at) >= '" . $conn->real_escape_string($start_date) . "'";
}
if (!empty($end_date)) {
    $conditions[] = "DATE(o.created_at) <= '" . $conn->real_escape_string($end_date) . "'";
}

$sql .= " WHERE " . implode(' AND ', $conditions);
$sql .= " ORDER BY o.id ASC"; // ID #1 at the top

$result = $conn->query($sql);
$orders = [];

while ($row = $result->fetch_assoc()) {
    $row['date_formatted'] = date('M d, Y', strtotime($row['created_at']));
    $row['time_formatted'] = date('h:i A', strtotime($row['created_at']));
    $row['total_formatted'] = number_format($row['total_amount'], 2);
    $orders[] = $row;
}

while (ob_get_level()) ob_end_clean(); 
echo json_encode($orders);
exit;