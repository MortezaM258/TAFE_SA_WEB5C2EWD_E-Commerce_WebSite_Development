<?php

require_once('config.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try 
{
    $mysqli = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    echo "Connection successful";

}

catch (Exception $ex) 
{
    error_log($ex->getMessage());
    echo "Connection failed ";
}

?>