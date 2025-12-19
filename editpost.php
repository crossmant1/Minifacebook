<?php
	require "session_auth.php";
	require "database.php";
	
	$nocsrftoken = $_POST["nocsrftoken"];
	if(!isset($nocsrftoken) or ($nocsrftoken!=$_SESSION['nocsrftoken'])){
		echo "<script>alert('cross-site forgery is detected!');</script>";
		header("Refresh:0; url=logout.php");
		die();
	}

	$original_title = $_POST['original_title'];
	$new_title = $_POST['new_title'];
	$content = $_POST['content'];
	$username = $_SESSION['username'];

	editPost($original_title, $new_title, $content, $username);  

	if($original_title !== $new_title) {
		updateCommentTitles($original_title, $new_title);
	}	
  	
  	header("Refresh:0; url=index.php");
  	die();
?>

