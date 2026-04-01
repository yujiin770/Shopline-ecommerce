<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php'; // Required for session

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $security_answer = trim($_POST['security_answer']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $errors = [];

    // --- 1. ROBUST VALIDATION BLOCK ---

    // Check for empty fields
    if (empty($password) || empty($confirm_password) || empty($security_answer)) {
        $errors[] = "Please fill in all required fields.";
    }
    
    // Check if passwords match
    if ($password !== $confirm_password) {
        $errors[] = "The new passwords do not match.";
    }

    // === THIS IS THE ADDED PASSWORD STRENGTH VALIDATION ===
    $uppercase = preg_match('@[A-Z]@', $password);
    $lowercase = preg_match('@[a-z]@', $password);
    $number    = preg_match('@[0-9]@', $password);
    $specialChars = preg_match('@[^\w]@', $password); // [^\w] matches any character that is not a word character (special char)
    
    if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8 || strlen($password) > 15) {
        $errors[] = 'Password must be 8-15 characters and include at least one uppercase letter, one lowercase letter, one number, and one special character.';
    }
    // === END OF ADDED VALIDATION ===


    // --- 2. HANDLE VALIDATION FAILURE ---
    // If there are any errors, redirect back immediately
    if (!empty($errors)) {
        $_SESSION['reset_errors'] = $errors;
        // We must pass the email back in the session so the form can re-query the security question
        $_SESSION['reset_email_for_repost'] = $email;
        header("Location: ../forgot_password.php"); // Send user back to the start of the process
        exit();
    }
    
    // --- 3. PROCEED IF VALIDATION PASSES ---
    // Fetch the stored hashed answer from the database
    if ($stmt = $conn->prepare("SELECT security_answer FROM users WHERE email = ?")) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            // Verify the submitted security answer against the stored hash
            if (password_verify(strtolower($security_answer), $user['security_answer'])) {
                // SUCCESS: The answer is correct. Hash and update the new password.
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                if ($update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?")) {
                    $update_stmt->bind_param("ss", $hashedPassword, $email);
                    $update_stmt->execute();
                    
                    // Redirect to login with a success message
                    header("Location: ../login.php?status=pw_reset_success");
                    exit();
                }
            }
        }
    }
    
    // FAILURE: If we reach here, the security answer was wrong or a DB error occurred.
    // Redirect with a generic error message for security.
    $_SESSION['reset_errors'] = ["The security answer was incorrect. Please try again from the beginning."];
    header("Location: ../forgot_password.php");
    exit();
}
?>