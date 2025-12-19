<?php
	require "session_auth.php";
	require "database.php";
	
	$nocsrftoken = $_POST["nocsrftoken"];
	if(!isset($nocsrftoken) or ($nocsrftoken!=$_SESSION['nocsrftoken'])){
		echo "<script>alert('cross-site forgery is detected!');</script>";
		header("Refresh:0; url=logout.php");
		die();
	}

	// title
	
    	if (empty($_POST["title"]) or !preg_match('/^[a-zA-Z0-9\s.,!?]{1,50}$/', $_POST["title"])) {//if title is empty, then sends user to try again
    		echo "<script>alert('empty title');</script>";
      		header("Refresh:0; url=postform.php");
			die();
    	}
  	

  	// content
	if (empty($_POST["content"]) or !preg_match('/^[a-zA-Z0-9\s.,!?]{1,500}$/', $_POST["content"])) {//if content of post is emtpy, user can try again
	    	echo "<script>alert('empty content');</script>";
      		header("Refresh:0; url=postform.php");
			die();
    	}
  	
  	
  	$username= $_SESSION['username'];//gathers the user's username from session information
  	
  	$title = htmlentities($_POST["title"]);//sanitizes input to prevent injection attacks
	$content = htmlentities($_POST["content"]);
  	
  	addPost($title, $content, $username);//calls a function in database.php to make the post
  	header("Refresh:0; url=index.php");
  	die();
  	
?>

