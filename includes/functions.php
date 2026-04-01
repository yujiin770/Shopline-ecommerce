<?php
// Start the session only if it's not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if a user is currently logged in.
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * If the user is not logged in, redirects them to the login page and stops script execution.
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: /Shopline/login.php?error=unauthorized');
        exit();
    }
}

/**
 * Checks if the logged-in user is an admin.
 */
function is_admin() {
    return is_logged_in() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * If the user is not an admin, it redirects them and stops script execution.
 */
function require_admin() {
    if (!is_admin()) {
        header('Location: /Shopline/login.php?error=unauthorized');
        exit();
    }
}

/**
 * === NEW FUNCTION: Checks if the logged-in user is a customer. ===
 */
function is_customer() {
    return is_logged_in() && isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

/**
 * === NEW FUNCTION: If the user is not a customer, it redirects them and stops script execution. ===
 * This is the security guard for all customer-only pages.
 */
function require_customer() {
    if (!is_customer()) {
        // If the user is an admin, send them to their dashboard. Otherwise, send to login.
        if (is_admin()) {
            header('Location: /Shopline/admin/dashboard.php');
        } else {
            header('Location: /Shopline/login.php?error=unauthorized');
        }
        exit();
    }
}
?>