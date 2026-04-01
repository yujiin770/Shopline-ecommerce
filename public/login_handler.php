<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header('Location: /Shopline/login.php?error=empty');
        exit();
    }

    // Prepare query to get user details
    $stmt = $conn->prepare("SELECT id, full_name, password, role, login_attempts, lockout_time FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // --- STEP 1: Check Lockout ---
        // We compare the lockout_time in the DB with the current time in the DB
        $lock_check = $conn->query("SELECT id FROM users WHERE id = {$user['id']} AND lockout_time > NOW()");
        
        if ($lock_check->num_rows > 0) {
            header('Location: /Shopline/login.php?error=locked');
            exit();
        }

        // --- STEP 2: Verify Password ---
        if (password_verify($password, $user['password'])) {
            // SUCCESS: Reset everything
            $stmt_reset = $conn->prepare("UPDATE users SET login_attempts = 0, lockout_time = NULL WHERE id = ?");
            $stmt_reset->bind_param("i", $user['id']);
            $stmt_reset->execute();

            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            $redirect = ($user['role'] == 'admin') ? "/Shopline/admin/dashboard.php" : "/Shopline/customer/shop.php";
            header("Location: $redirect");
            exit();
        } else {
            // FAILURE: Increment attempts
            $new_attempts = $user['login_attempts'] + 1;
            
            if ($new_attempts >= 3) {
                // LOCK for 2 minutes using Database Time
                $conn->query("UPDATE users SET login_attempts = $new_attempts, lockout_time = DATE_ADD(NOW(), INTERVAL 2 MINUTE) WHERE id = {$user['id']}");
                header("Location: /Shopline/login.php?error=locked");
            } else {
                $conn->query("UPDATE users SET login_attempts = $new_attempts WHERE id = {$user['id']}");
                header("Location: /Shopline/login.php?error=invalid");
            }
            exit();
        }
    } else {
        // No user found
        header('Location: /Shopline/login.php?error=invalid');
        exit();
    }
}