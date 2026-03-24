<?php

// validate_form.php is the file that will process the form data when the user submits the form.

//The isset() function checks whether a variable is set, which means that it has to be declared and is not NULL.
//This function returns true if the variable exists and is not NULL, otherwise it returns false.

if(isset($_POST["submit"]))
{
    // Read the valuses from the form and store them in variables
    //The ucwords() function converts the first character of each word in a string to uppercase.
    $name = ucWords($_POST['name']);
    $email = $_POST['email'];


    //The strstr() function searches for the first occurrence of a string inside another string.
    if ((empty($name)) || (empty($email))) 
        {
            echo "Please fill in all required fields.";
        } 
    else if (!(strstr($email, "@")) or !(strstr($email , "."))) 
        {
            echo "Please enter a valid email address.";
        }
    else {
            echo "Form Submitted <br/>";
            echo "Name: $name <br/> Email: $email";
    } 

}
?>