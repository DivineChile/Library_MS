<?php
// includes/db.php

$host = 'localhost';        // Database host
$user = 'root';             // Database username
$pass = '';                 // Database password
$db   = 'library_db';       // Your database name

// Create MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
