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
$role = isset($_GET['role']) ? trim($_GET['role']) : '';

$sql = "SELECT id, full_name, email, role FROM users";
$conditions = [];

if (!empty($search)) {
    $s = "%" . $conn->real_escape_string($search) . "%";
    $conditions[] = "(full_name LIKE '$s' OR email LIKE '$s')";
}
if (!empty($role)) {
    $conditions[] = "role = '" . $conn->real_escape_string($role) . "'";
}

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(' AND ', $conditions);
}

// Fixed: ID #1 at the top
$sql .= " ORDER BY id ASC";

$result = $conn->query($sql);
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

while (ob_get_level()) ob_end_clean(); 
echo json_encode($users);
exit;