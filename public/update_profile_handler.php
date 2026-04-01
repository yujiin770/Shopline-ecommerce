<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_login(); // Requires any logged-in user to be here

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    // Determine the correct page to redirect back to based on user's role
    $redirect_url = is_admin() ? '../admin/profile.php' : '../customer/profile.php';

    // --- LOGIC FOR UPDATING PERSONAL DETAILS (Name/Email) ---
    if (isset($_POST['update_details'])) {
        $fullName = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        
        // Basic validation
        if (empty($fullName) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['message'] = "Please provide a valid full name and email address.";
            $_SESSION['message_type'] = "danger";
            header("Location: " . $redirect_url);
            exit();
        }

        // (Optional but recommended: Check if the new email is already taken by another user)

        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $fullName, $email, $user_id);
        
        if ($stmt->execute()) {
            $_SESSION['user_full_name'] = $fullName; // Update the name in the session for the welcome message
            $_SESSION['message'] = "Your details have been updated successfully.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error updating details. The email may already be in use.";
            $_SESSION['message_type'] = "danger";
        }
        $stmt->close();
    }

    // --- LOGIC FOR CHANGING PASSWORD ---
    elseif (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $errors = [];

        // 1. Fetch current password from DB to verify
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        // 2. Perform all validations
        if (!$user || !password_verify($current_password, $user['password'])) {
            $errors[] = "Your current password was incorrect.";
        }
        if (empty($new_password)) {
            $errors[] = "New password cannot be empty.";
        }
        if ($new_password !== $confirm_password) {
            $errors[] = "The new passwords do not match.";
        }
        
        // === THIS IS THE COMPLETED PASSWORD STRENGTH VALIDATION ===
        $uppercase = preg_match('@[A-Z]@', $new_password);
        $lowercase = preg_match('@[a-z]@', $new_password);
        $number    = preg_match('@[0-9]@', $new_password);
        $specialChars = preg_match('@[^\w]@', $new_password);
        
        if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($new_password) < 8 || strlen($new_password) > 15) {
            $errors[] = 'The new password must be 8-15 characters and include an uppercase letter, a lowercase letter, a number, and a special character.';
        }
        // === END OF VALIDATION ===

        // 3. Process the result
        if (empty($errors)) {
            // SUCCESS: All checks passed. Hash and update the password.
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $hashedPassword, $user_id);
            
            if ($update_stmt->execute()) {
                $_SESSION['message'] = "Your password has been changed successfully.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "An error occurred while updating your password.";
                $_SESSION['message_type'] = "danger";
            }
            $update_stmt->close();
        } else {
            // FAILURE: There were validation errors.
            $_SESSION['message'] = implode("<br>", $errors);
            $_SESSION['message_type'] = "danger";
        }
    }

    // Redirect back to the appropriate profile page with the message
    header("Location: " . $redirect_url);
    exit();
}
?>