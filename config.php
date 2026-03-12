<?php
// Use Wasmer environment variables for DB connection
$servername = getenv('DB_HOST') ?: 'localhost';
$username   = getenv('DB_USERNAME') ?: 'root';
$password   = getenv('DB_PASSWORD') ?: '';
$dbname     = getenv('DB_NAME') ?: 'crm_pos';
$port       = getenv('DB_PORT') ?: 3306;

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Optional: set UTF-8 charset to avoid encoding issues
mysqli_set_charset($conn, "utf8");
?>