<?php
	require "session_auth.php";
	require "database.php";
	
	$nocsrftoken = $_POST["nocsrftoken"];
	if(!isset($nocsrftoken) or ($nocsrftoken!=$_SESSION['nocsrftoken'])){
		echo "<script>alert('cross-site forgery is detected!');</script>";
		header("Refresh:0; url=logout.php");
		die();
	}

  	// comment
	if (empty($_POST["comment"]) or strlen($_POST["comment"])>200) {//limit comment length
	    	echo "<script>alert('Comment is empty or too long');</script>";
      		header("Refresh:0; url=index.php");
		die();
    	}
  	
  	$title = htmlentities($_POST["title"]);//sanitizes input to prevent injection attacks
	$comment = htmlentities($_POST["comment"]);
	
  	  $title=$_POST["title"];
  	  $comment=$_POST["comment"];
  	  $username=$_SESSION["username"];
  	addComment($title, $comment, $username);
  	header("Refresh:0; url=index.php");
  	die();
  	
  	
?>

