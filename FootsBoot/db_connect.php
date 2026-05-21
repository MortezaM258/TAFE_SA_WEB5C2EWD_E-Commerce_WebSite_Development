<?php

 // Database connection script
 

$serverName = "localhost";
$userName = "root"; 
$password = "";     
$dbName = "footsboot"; 

// Create connection
$conn = new mysqli($serverName, $userName, $password, $dbName);

// Check connection [cite: 66]
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>