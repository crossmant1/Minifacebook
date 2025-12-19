<?php
	require "database.php";

	// username
	if (empty($_POST["username"])) {//checks if username is empty
    	header("Refresh:0; url=registrationform.php");
		die();
  	} else {
    		$username = sanitize_input($_POST["username"]);
	 if (strlen($username)<6) {//checks if username is at least 6 characters long
    		echo "<script>alert('Username is too short');</script>";
      		header("Refresh:0; url=registrationform.php");
			die();
    		}
  	}

  	// password
  	//these make sure password matches the confirmed password, is not empty, has no spaces or illegal characters, and has one uppercase and one lowercase letter, a number and is at least 6 characters. 
  	if($_POST["password"] !=$_POST["confirmPassword"]){
    		header("Refresh:0; url=registrationform.php");
    		echo "<script>alert('Passwords do not match');</script>";
		die();
  	}
	if (empty($_POST["password"])) {
    		header("Refresh:0; url=registrationform.php");
    		echo "<script>alert('password box is empty');</script>";
		die();
	
	
  	} else {
	    $password = sanitize_input($_POST["password"]);
	    if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}/",$password)) {
	    	echo "<script>alert('password must have 1 uppercase letter, 1 lowercase letter, 1 number, and be at least 6 characters');</script>";
      		header("Refresh:0; url=registrationform.php");
			die();
    		}
  	}

  	// first name
  	//these make sure the first name just has letters and is not blank
  	if (empty($_POST["firstName"])) {
 		echo "<script>alert('first name blank');</script>";
    		header("Refresh:0; url=registrationform.php");
		die();
  	} else {
	    $firstName = sanitize_input($_POST["firstName"]);
	    if (!preg_match("/^[a-zA-Z-' ]*$/",$firstName)) {
	    	echo "<script>alert('first name must contain only letters');</script>";
      		header("Refresh:0; url=registrationform.php");
			die();
    		}
  	}

  	// last name
  	//same idea as first name
  	if (empty($_POST["lastName"])) {
		echo "<script>alert('last name blank');</script>";
    		header("Refresh:0; url=registrationform.php");
		die();
  	} else {
	    $lastName = sanitize_input($_POST["lastName"]);
	    if (!preg_match("/^[a-zA-Z-' ]*$/",$lastName)) {
	    	echo "<script>alert('Last name must contain only letters');</script>";
      		header("Refresh:0; url=registrationform.php");
			die();
    		}
  	}

  	// phone number
  	// ensure phone number is not blank and contains only numbers
  	if (empty($_POST["phoneNumber"])) {
	echo "<script>alert('phone number blank');</script>";
    	header("Refresh:0; url=registrationform.php");
		die();
  	} else {
	    $phoneNumber = sanitize_input($_POST["phoneNumber"]);
	    if (!preg_match("/^[0-9]/",$phoneNumber)) {
	    	echo "<script>alert('Phone number must contain only numbers');</script>";
      		header("Refresh:0; url=registrationform.php");
			die();
    	}
  	}

  	// email
  	//ensure email is not blank, has an @ symbol and contains no spaces
  	if (empty($_POST["email"])) {
    		header("Refresh:0; url=registrationform.php");
	    	echo "<script>alert('email blank');</script>";
		die();
  	} else {
	    $email = sanitize_input($_POST["email"]);
	    if (!str_contains($email, "@") or str_contains($email, " ")) {
	    	echo "<script>alert('Email missing @ or has a space');</script>";
      		header("Refresh:0; url=registrationform.php");
			die();
    		}
  	}

	
	$isSuperUser=0;
	

	addNewUser($username, $password, $firstName, $lastName, $phoneNumber, $email, $isSuperUser);//sends data over to database.php to be put in database

	function sanitize_input($input) {//removes illegal characters and spaces
		$input = trim($input);
		$input = stripslashes($input);
		$input = htmlspecialchars($input);
		return $input;
	}

?>
<header> Account created succesfully </header>
<a href="loginform.php">Login</a>



