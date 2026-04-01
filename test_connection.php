<?php

echo "<h1>Database Connection Test</h1>";

$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$dbname = "shopline_db";

// --- TEST 1: Connect to MySQL Server ---
echo "<h3>Test 1: Connecting to MySQL Server...</h3>";
$conn_server = new mysqli($servername, $username, $password);

if ($conn_server->connect_error) {
    // If this fails, the server is not running or credentials are wrong.
    die("<p style='color:red;'><strong>SERVER CONNECTION FAILED:</strong> " . $conn_server->connect_error . "</p>");
} else {
    echo "<p style='color:green;'><strong>SERVER CONNECTION SUCCESSFUL!</strong></p>";
    $conn_server->close();
}

// --- TEST 2: Connect to the 'chrono_royale_db' Database ---
echo "<h3>Test 2: Connecting to the '$dbname' Database...</h3>";
$conn_db = new mysqli($servername, $username, $password, $dbname);

if ($conn_db->connect_error) {
    // This is the error you are seeing.
    die("<p style='color:red;'><strong>DATABASE CONNECTION FAILED:</strong> " . $conn_db->connect_error . "</p>");
} else {
    echo "<p style='color:green;'><strong>DATABASE CONNECTION SUCCESSFUL!</strong></p>";
    echo "<p>Everything seems to be configured correctly.</p>";
    $conn_db->close();
}

?>