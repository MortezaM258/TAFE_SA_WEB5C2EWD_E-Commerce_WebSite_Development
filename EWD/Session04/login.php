<?php

session_start();


//Validate whether the form has been submitted
if (isset($_POST['Submit'])) 
    {
  
    //Get the form data

    //The filter_var() function filters a variable with the specified filter.

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    //Validate the form data
    if (($email == "" && $password == "") )
        {
            echo 'Please enter your email and password';
        }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
        {
            echo 'Please enter a valid email address';
        }
    //In a real application, you would typically check the email and password against a database to authenticate the user.
    //For this example, we will use hardcoded values for demonstration purposes.
    else if ($email == "user@example.com" && $password == "password123")
        {
            //Store information in session variables

            
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;
            header("Location: member_page.php");
            exit();

        }
    else
        {
            echo "Invalid email or password. Please try again.";
        }

       
}
?>