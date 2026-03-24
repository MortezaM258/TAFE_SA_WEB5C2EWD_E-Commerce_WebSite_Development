<?php
	session_start();
	//Distroy the session
	unset($_SESSION['username']);
	unset($_SESSION['first_name']);
	unset($_SESSION['last_name']);
	unset($_SESSION['email']);
	unset($_SESSION['phone']);
	session_destroy();
	//Redirect user back to the login page
	header("Location:login.html");
	exit();
?>
