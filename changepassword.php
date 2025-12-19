<?php
	require "session_auth.php";
	require "database.php";
	
	$username= $_SESSION['username'];
	$newpassword= $_REQUEST["newpassword"];
	$nocsrftoken = $_POST["nocsrftoken"];
	if(!isset($nocsrftoken) or ($nocsrftoken!=$_SESSION['nocsrftoken'])){//checks to make sure the csrf tokens match
		echo "<script>alert('cross-site forgery is detected!');</script>";
		header("Refresh:0; url=logout.php");
		die();
	}

	if(isset($username) AND isset($newpassword)){//checks if passwords match
		if($_POST["newpassword"] !=$_POST["confirmPassword"]){
    			header("Refresh:0; url=changepasswordform.php");
    			echo "<script>alert('Passwords do not match');</script>";
			die();
  		}
	if (empty($_POST["newpassword"])) {//checks for empty password
    		header("Refresh:0; url=changepasswordform.php");
    		echo "<script>alert('password box is empty');</script>";
		die();
	
	
  	} else {
	    $newpassword = sanitize_input($_POST["newpassword"]);//sanitizes password
	    if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}/",$newpassword)) {//makes sure password has one capital and lowercase letter, a number and is at least 6 characters. 
	    	echo "<script>alert('Password must contain 1 capital letter, 1 lowercase letter, a number, and be at least 6 characters long.');</script>";
      		header("Refresh:0; url=changepasswordform.php");
			die();
    		}
  	}
	
		//echo "Debug:changepassword.php->Got: username=$username;newpassword=$newpassword\n<br>";
		if(changepassword($username, $newpassword)){//calls change password function in database.php
			echo "Your password has been changed.";	
		} else{
			echo "Error: Cannot change password.";
		}
	}else{
		echo "No provided username/password to change.";
		exit();
	}
	
	function sanitize_input($input) {//sanitizes input by removing spaces and illegal characters.
		$input = trim($input);
		$input = stripslashes($input);
		$input = htmlspecialchars($input);
		return $input;
	}
?>
<head>
	<title>Change Password</title>
</head>

<a href="index.php">Home</a> | <a href="logout.php">Logout</a>



