<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password']; // This could be empty

    // Update password only if a new one is provided
    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, role=?, password=? WHERE id=?");
        $stmt->bind_param("ssssi", $fullName, $email, $role, $hashedPassword, $id);
    } else {
        // Update without changing the password
        $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, role=? WHERE id=?");
        $stmt->bind_param("sssi", $fullName, $email, $role, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['message'] = "User account updated successfully!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error updating user account.";
        $_SESSION['message_type'] = "danger";
    }
    $stmt->close();
    header("Location: ../admin/manage_users.php");
    exit();
}
?>