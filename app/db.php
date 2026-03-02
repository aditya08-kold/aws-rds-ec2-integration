<?php
$host = "rds-integration.cv62a8c0cf24.ap-south-1.rds.amazonaws.com";
$user = "admin";
$password = "YOUR_DB_PASSWORD";
$database = "devops_app";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

