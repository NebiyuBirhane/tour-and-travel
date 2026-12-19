<?php
$servername = "localhost"; // Host name
$username = "root"; // MySQL username
$password = ""; // (no password)
$dbname = "hawelti_db"; //  database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>