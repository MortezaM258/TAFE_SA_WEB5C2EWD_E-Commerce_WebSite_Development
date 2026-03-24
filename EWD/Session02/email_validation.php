<?php
// Simple email validation function
$email = "Morteza@yahoo.com";

function validate_email($email) {
    // Remove whitespace from the beginning and end of the email
    $email = trim($email);
    
    // Check if the email is empty
    if (empty($email)) {
        $message = "Email address is required.";
        
    }
    
    // Validate the email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    }
    elseif ((strlen($email) < 6)||(strlen($email) > 256)) {
        $message = "Email address is not within the valid length range (6-256 characters).";
    }
    else {
        $message = "Email address is valid.";
    }   
    
    return $message;
}
$email = "Morteza@yahoo.com";
$email2 = "Mortezaahoo.com";
$email3 = "Moa@yahoo.com";
echo "<br/>".validate_email($email);
echo "<br/>".validate_email($email2);
echo "<br/>".validate_email($email3);

    ?>