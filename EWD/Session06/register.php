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
        if($_SERVER["REQUEST_METHOD"] == "POST")
        {
          // Capture and sanitize user inputs from the form
          $first_name = trim(preg_replace('/[^a-zA-Z\s]/', '', $_POST['first_name']));
          $last_name = trim(preg_replace('/[^a-zA-Z\s]/', '', $_POST['last_name']));
          $phone = trim(preg_replace('/[^0-9\s\-\+\(\)]/', '', $_POST['phone']));
          $email = trim(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
          $password = trim($_POST['password']);
          $repassword = trim($_POST['repassword']);
          
          // Validate required fields
          if ($first_name == "" || $last_name == "" || $phone == "" || $email == "" || $password == "" || $repassword == "")
          {
              echo '<div class="error-message"> Required fields cannot be blank </div>';
          }
          //Validate email
          elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo '<div class="error-message"> Invalid email address </div>';
          } 
          //Validate password length (at least 6 characters)
          elseif (strlen($password) < 6 || strlen($password) > 8) 
          {
              echo '<div class="error-message"> Password must be between 6 and 8 characters</div>';
          }
          //Validate the password against re-password
          elseif ($password != $repassword) 
          {
              echo '<div class="error-message">Passwords do not match</div>';
          }
          else {
              //Connect to the server and add a new record 
              require_once('conn_cartdb.php');
              //Define the insert query

              $query = "insert into customers values (?, ?, ?, ?, ?)";
              //Run the query
              try {
                  //Prepare the query
                  $stmt = $mysqli->prepare($query);
                  //Encrypt the password using password_hash function
                  $key = "123456789a"; // This is a simple key for demonstration. In production, use a more secure key management strategy.
                  //$password = password_hash($password, PASSWORD_DEFAULT);
                    $password = crypt( $password, $key);
                  //Bind the parameters
                  $stmt ->bind_param("sssss", $first_name, $last_name, $phone,$password, $email);
                  //Execute the query
                  $stmt ->execute();
                  //Close the connection
                  $stmt->close();
                  //Display a thank you message
                  //echo '<div class="success-message">Registration Successful!</div>';
                  //Build the message
                  $message = '<div class="success-message">Registration Successful!</div>';
                  echo $message;
                  //mail($email, "Website Registration",$message);
                  echo '<a href="login.html" class="action-btn">Continue to Login</a>';
                  $mysqli->close();
              } 
              catch(Exception $ex) {
                  //Display an error message and exit
                  echo '<div class="error-message"> Error inserting to the database</div>';
                  echo '<div class="back-link"><a href="register.html">← Back to Registration Form</a></div>';
              }	
          }
        }
        else
        {
            header("Location:register.html");
            exit();
        }
        ?>
    </div>
</body>
</html>
