<?php
// Require necessary files
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// SECURITY: This is a protected action. Only a logged-in admin can create users.
// require_admin() will start the session and redirect if the user is not an admin.
require_admin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get and validate data from the form
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $errors = [];

    // Basic validation
    if (empty($fullName) || empty($email) || empty($password) || empty($role)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if ($role !== 'customer' && $role !== 'admin') {
        $errors[] = "Invalid role selected."; // Security check
    }

    // Password strength validation (same as public registration)
    $uppercase = preg_match('@[A-Z]@', $password);
    $lowercase = preg_match('@[a-z]@', $password);
    $number    = preg_match('@[0-9]@', $password);
    $specialChars = preg_match('@[^\w]@', $password);
    if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8 || strlen($password) > 15) {
        $errors[] = 'Password does not meet the strength requirements.';
    }

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "An account with this email already exists.";
        }
        $stmt->close();
    }

    // 2. If there are no errors, proceed
    if (empty($errors)) {
        // === THIS IS THE KEY STEP: HASH THE PASSWORD ===
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        // ===============================================

        // 3. Insert the new user into the database
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullName, $email, $hashedPassword, $role);

        if ($stmt->execute()) {
            // Success! Redirect back to the user list with a success message.
            header("Location: ../admin/manage_users.php?status=user_added");
        } else {
            // Database error
            $_SESSION['errors'] = ["A database error occurred."];
            header("Location: ../admin/manage_users.php?status=add_failed");
        }
        $stmt->close();
    } else {
        // 4. If there were errors, store them in the session and redirect back
        $_SESSION['errors'] = $errors;
        header("Location: ../admin/manage_users.php?status=add_failed");
    }

    $conn->close();
    exit();
}
?>