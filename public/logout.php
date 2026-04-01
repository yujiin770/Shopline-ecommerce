<?php
// 1. You must start the session to be able to access and destroy it.
session_start();

// 2. Unset all of the session variables.
// $_SESSION = array(); is a strong way to clear all session data.
$_SESSION = array();

// 3. Destroy the session itself.
// This function removes the session data from the server.
session_destroy();

// 4. Redirect the user to the login page.
// We can add a URL parameter to show a friendly "logged out" message.
header("Location: ../login.php?status=logged_out");

// 5. Ensure that no further code is executed after the redirect.
exit();
?>