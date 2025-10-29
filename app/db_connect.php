<?php
session_start();
// Retrieve connection details from environment variables set in docker-compose.yml
$host = getenv('MYSQL_HOST') ?: 'db';
$user = getenv('MYSQL_USER') ?: 'user';
$pass = getenv('MYSQL_PASSWORD') ?: 'password';
$db   = getenv('MYSQL_DATABASE') ?: 'event_db';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Optional: Start session for admin functionality
?>