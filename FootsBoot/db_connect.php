<?php
/**
 * Database connection script
 * Standards: ITWorks (lowerCamelCase variables)
 */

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

// To test, you can uncomment the line below:
// echo "Connected successfully"; 
?>