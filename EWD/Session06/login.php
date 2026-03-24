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
		//start the new session
		session_start();
		//Read the email and the password
		//Sanitize email address 
		$email = trim(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
        $password = trim($_POST['password']);
		if ((empty($email)) || (empty($password)))
		{
			//Redirect user back to the login page
			header("Location:login.html");
			exit();
		}
		else
			{   
			//connect to server and select database
			require_once('conn_cartdb.php');
			//Create a select query to select user details using the email and the password
			$query = "select * from customers where email = ? and password = ?";
			//Prepare the query
			$stmt = $mysqli->prepare($query);
			//Get the encrypted password 
			$key = "123456789a"; // This is a simple key for demonstration. In production, use a more secure key management strategy.
			$password = crypt( $password, $key);
			//Bind the parameters
			$stmt->bind_param("ss", $email, $password);
			//Execute the query
			$stmt->execute();
			//Get the results
			$result = $stmt->get_result();
			//Close the connection
			$mysqli->close();
			//get the number of rows in the result set; should be 1 if a match
			if ($result->num_rows == 1) {
				//if authorized, get the values of firstname lastname, phone and email
				$row = $result->fetch_array();
				//save the values in session variables
				$_SESSION['first_name'] = $row['first_name'];
				$_SESSION['last_name'] = $row['last_name'];
				$_SESSION['email'] = $row['email'];
				$_SESSION['phone'] = $row['phone'];
				echo"<h2> Authentication Succeed !!! </h2>";
				echo"<a href=member_page.php> Click Here to goto Member Page </a>"; 
			}
			else
				{
					//Display an error message and exit
                  echo '<div class="error-message"> Invalid username or password</div>';
                  echo '<div class="back-link"><a href="login.login">Back to Login Page</a></div>';
				}
		}
	}
	else
    {
		header("Location:login.html");
		exit();
    }
?>
</div>
</body>
</html>