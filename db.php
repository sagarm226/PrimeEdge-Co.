<?php
$servername = "localhost";
$username = "root";
$password = ""; // Use your MySQL root password
$database = "design_architecture";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
