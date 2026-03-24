<?php
date_default_timezone_set('Australia/Adelaide');
session_start();

if (!isset($_SESSION['email'])) 
    {
        header("Location: login.html");
        exit();
    }
else 
    {
        $email = $_SESSION['email'];
        $time = date("Y-m-d H:i:s");
        echo "<h2> Welcome back </h2> <br/>";
        echo "<p>Email: " . $email . " You have successfully logged in. </p>";
        echo "<p>Login Time: " . $time . "</p>";
        echo '<p><a href="logout.php">Logout</a></p>';
        
    }

?>