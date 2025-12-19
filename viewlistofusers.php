<?php
	require "database.php";
	require "session_auth.php";
	$rand= bin2hex(openssl_random_pseudo_bytes(16));
	$_SESSION["nocsrftoken"]=$rand;
	
	//displays every line from the users database except the password. 
	$mysqli = new mysqli ("localhost","admin", "student", "team_project");

	
	$prepared_sql = "SELECT username, firstName, lastName, phoneNumber, email FROM users;";
	if(!$stmt = $mysqli->prepare($prepared_sql))
	{
		echo "prepared statement error.";
	}

	if(!$stmt->execute()) echo "execute failed";
	$username=NULL;
	$firstName=NULL;
	$lastName=NULL;
	$phoneNumber=NULL;
	$email=NULL;
	
	if(!$stmt->bind_result($username, $firstName, $lastName, $phoneNumber, $email)){
	 echo "Binding failed";
	}
	$num_rows=0;
	while($stmt->fetch()){
		echo "USERNAME: " . htmlentities($username) . " FIRST NAME: " . htmlentities($firstName) . " LAST NAME: " . htmlentities($lastName) . " PHONE NUMBER: " . htmlentities($phoneNumber) . " EMAIL: " . htmlentities($email) . "<br> \n";
		$num_rows++;
	}


?>
<a href="index.php">Go Back</a> 
