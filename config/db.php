<?php
// Database configuration
$host = "localhost";      // Usually localhost
$db_name = "dfm_db";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($host, $username, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset to avoid issues
$conn->set_charset("utf8");

// echo "Connected successfully";
?>