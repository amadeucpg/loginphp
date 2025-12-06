<?php
$servername = "localhost";
$username = "amadeu";
$password = "96812569";
$dbname = "banco";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>