<?php
$host = "localhost";
$user = "root"; // default XAMPP MySQL user
$password = ""; // default XAMPP MySQL password
$database = "intern_crud_db";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>