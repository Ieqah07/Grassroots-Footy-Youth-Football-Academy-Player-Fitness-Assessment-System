<?php
// Database connection settings
$host = "localhost";
$username = "root";
$password = "root123";
$database = "grassroots_footy";
$port = 3307;

// Create database connection
$conn = new mysqli($host, $username, $password, $database, $port);

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");

?>