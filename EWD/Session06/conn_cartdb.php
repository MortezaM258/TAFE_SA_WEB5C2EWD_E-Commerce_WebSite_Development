<?php
// Include database configuration
require_once("config.php");

//connect to the db
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try 
{
    
    $mysqli = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    
    // Check if connection was successful
    if ($mysqli->connect_error) {
        throw new Exception("Connection failed: " . $mysqli->connect_error);
    }
    //echo "Database connected successfully!<br>";
}
catch (Exception $ex)
{
    error_log($ex->getMessage());
    exit("Error connecting to the database: " . $ex->getMessage());
}
?>