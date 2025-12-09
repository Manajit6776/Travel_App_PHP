<?php
$servername = "sql211.infinityfree.com";
$username = "if0_39786395"; // Replace with your database username
$password = "nnkx0HHGxY"; // Replace with your database password
$dbname = "if0_39786395_tms_lite"; // The name of the database you created

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}