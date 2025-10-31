<?php
$host = "localhost";
$user = "215576";              // Login
$password = "zcgXzIib92mOMQbs"; // Password
$database = "215576";          // Database name

// Creating a connection to the database
$conn = new mysqli($host, $user, $password, $database);

// Checking the connection
if ($conn->connect_error) {
    die("Yhteys epäonnistui: " . $conn->connect_error);
}
?>



