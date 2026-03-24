<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
<div class="message-container">

<?php
//Start the session
session_start();
//Validate the session using stored session variables such as email
if (isset($_SESSION['email']))
{
	//Read the values from the session	
    $first_name = $_SESSION['first_name'];
    $last_name = $_SESSION['last_name'];
    $phone = $_SESSION['phone'];
    $email = $_SESSION['email'];
	
    //Display a welcome message
    echo "<h2> Welcome back $first_name $last_name </h2>";
    echo "Email: $email </br>";
    echo "Phone: $phone </br>";
	echo"<h2><p><p><p> <a href=logout.php>Logout </a> </p></p></p></h2>";
}
else
{
	//redirect back to login form if not authorized
  	header("Location:login.html");
    exit();
}
?>
</div>
</body>
</html>