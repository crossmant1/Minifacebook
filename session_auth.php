<?php
	
	//this .php file is required by most other files and makes sure the session is still active and the user is logged in
	$lifetime = 15*60;
	$path = "/minifacebook";
	$domain = "172.16.74.22";
	$secure = TRUE;
	$httponly = TRUE;
	session_set_cookie_params($lifetime, $path, $domain, $secure, $httponly);
	session_start();  
	if(!isset($_SESSION["logged"]) or $_SESSION["logged"] !=TRUE){
		echo "<script>alert('You have not logged in. Please login first.');</script>";
		header("Refresh:0; url=form.php");
		die();
	}
	if($_SESSION["browser"] !=$_SERVER["HTTP_USER_AGENT"]){
		echo "<script>alert('Session hijacking detected.')</script>";
		header("Refresh:0; url=form.php");
		die();
	}
?> 
