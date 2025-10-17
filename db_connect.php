<?php
// Database configuration
$servername = "localhost";      // MySQL server
$username   = "meduser";        // MySQL user you created
$password   = "StrongPassword123";  // Password for meduser
$dbname     = "MedicalHmr";     // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully to MedicalHmr!";
?>
