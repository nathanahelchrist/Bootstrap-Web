<?php
$servername = "localhost";
$username = "user20232023";
$password = "MG1bh5";
$dbname = "user20232023";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
