<?php
// Require necessary files
require_once '../includes/db_connect.php';
require_once '../includes/functions.php'; // This also starts the session

// Only process if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. RETRIEVE AND SANITIZE ALL FORM DATA ---
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $security_question = $_POST['security_question'] ?? ''; // Use null coalescing for safety
    $security_answer = trim($_POST['security_answer']);
    
    $errors = [];

    // --- 2. PERFORM ROBUST VALIDATION ---

    // Check for empty fields
    if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword) || empty($security_question) || empty($security_answer)) {
        $errors[] = "All fields, including the security question and answer, are required.";
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Validate passwords match
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match. Please try again.";
    }

    // Validate password strength
    $uppercase = preg_match('@[A-Z]@', $password);
    $lowercase = preg_match('@[a-z]@', $password);
    $number    = preg_match('@[0-9]@', $password);
    $specialChars = preg_match('@[^\w]@', $password);
    if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8 || strlen($password) > 15) {
        $errors[] = 'Password must be 8-15 characters and include at least one upper case letter, one number, and one special character.';
    }
    
    // --- 3. CHECK DATABASE IF VALIDATION PASSES ---
    if (empty($errors)) {
        // Check if email already exists to prevent duplicates
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "An account with this email address already exists.";
        }
        $stmt->close();
    }


    // --- 4. PROCESS THE REGISTRATION ---
    if (empty($errors)) {
        // SUCCESS: All checks passed. Proceed to create the user.

        // Hash the password for secure storage
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Hash the security answer for secure storage. 
        // Convert to lowercase to make matching case-insensitive.
        $hashedAnswer = password_hash(strtolower($security_answer), PASSWORD_DEFAULT);

        // Prepare the SQL INSERT statement with the new security fields
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, security_question, security_answer) VALUES (?, ?, ?, 'customer', ?, ?)");
        $stmt->bind_param("sssss", $fullName, $email, $hashedPassword, $security_question, $hashedAnswer);

        if ($stmt->execute()) {
            // Registration was successful. Redirect to the login page with a success status.
            header("Location: ../login.php?status=reg_success");
            exit();
        } else {
            // A database error occurred.
            $errors[] = "A server error occurred during registration. Please try again later.";
            $_SESSION['errors'] = $errors;
            header("Location: ../login.php");
            exit();
        }
        $stmt->close();

    } else {
        // FAILURE: There were validation errors.
        // Store the errors in the session and redirect back to the login page.
        // The script in login.php will display these errors in a SweetAlert.
        $_SESSION['errors'] = $errors;
        header("Location: ../login.php");
        exit();
    }

    $conn->close();
}
?>