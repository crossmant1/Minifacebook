<?php

	$mysqli = new mysqli ("localhost","admin", "student", "team_project");

		
	if($mysqli->connect_errno){//connects to the databse
		printf("Databse connection error: %s\n", $mysqli->connect_error);
		exit();
	}
  	
  	function changepassword($username, $newpassword) {//changes an existing users password
  		global $mysqli;
		$prepared_sql= "UPDATE users SET password=md5(?) WHERE username =?;";
		
		if(!$stmt = $mysqli->prepare($prepared_sql))
			return FALSE;
		$stmt->bind_param("ss",$newpassword, $username);
		if(!$stmt->execute()) return FALSE;
		return TRUE;
		}
	function addNewUser($username, $password, $firstName, $lastName, $phoneNumber, $email, $isSuperUser){//registers a user
		global $mysqli;
		
		$prepared_sql= "INSERT INTO users (username, password, firstName, lastName, phoneNumber, email, isSuperUser)
		VALUES(?, md5(?), ?, ?, ?, ?, ?)";
		
		if(!$stmt = $mysqli->prepare($prepared_sql))
			return FALSE;
		$stmt->bind_param("sssssss",$username, $password, $firstName, $lastName, $phoneNumber, $email, $isSuperUser);
		
		if(!$stmt->execute()) return FALSE;
		
		return TRUE;

  	}

  	function addPost($title, $content, $username) {// adds a post
  		global $mysqli;
  		$prepared_sql= "INSERT INTO posts (title, content, username) VALUES(?, ?, ?)";

  		if(!$stmt = $mysqli->prepare($prepared_sql))
			return FALSE;
		$stmt->bind_param("sss",$title, $content, $username);
		
		if(!$stmt->execute()) return FALSE;
		
		return TRUE;

  	}

  	function addComment($title, $comment, $username1) {//adds a comment
  		global $mysqli;
  		$prepared_sql= "INSERT INTO comment(title, comment, username1) VALUES(?, ?, ?)";

  		if(!$stmt = $mysqli->prepare($prepared_sql))
			return FALSE;
		$stmt->bind_param("sss",$title, $comment, $username1);
		
		if(!$stmt->execute()) return FALSE;
		
		return TRUE;
  	}
  	
  	function checkForSuperUser($username){//checks if a user is a superuser after loggin in
  		global $mysqli;
  		$prepared_sql = "SELECT isSuperUser FROM users WHERE username= ?;";
  		
  		if(!$stmt = $mysqli->prepare($prepared_sql))
			return FALSE;
  		
  		$stmt->bind_param("s", $username);
		
		if(!$stmt->execute()) return FALSE;
  		
  		$is_superUser=NULL;
  		$stmt-> bind_result($is_superUser);
  		
  		if($stmt->fetch() && $is_superUser==1){
  			$stmt->close();
  			return true;
  		}
  		if($stmt->fetch() && $is_superUser==0){
  			$stmt->close();
  			return false;
  		}
  		
  		return false;
  	
  	}

  	function editPost($title, $newTitle, $content, $username) {
  		global $mysqli;

  		$prepared_sql= "UPDATE posts SET title = ?, content = ? WHERE title = ? AND username = ?";

  		if(!$stmt = $mysqli->prepare($prepared_sql))
			return FALSE;
		$stmt->bind_param("ssss",$newTitle, $content, $title, $username);
		
		if(!$stmt->execute()) return FALSE;
		
		return TRUE;

  	}

  	function updateCommentTitles($oldTitle, $newTitle) {
  		global $mysqli;

  		$prepared_sql = "UPDATE comment SET title = ? WHERE title = ?";

  		if(!$stmt = $mysqli->prepare($prepared_sql))
			return FALSE;

		$stmt->bind_param("ss", $newTitle, $oldTitle);

		if(!stmt->execute()) return FALSE;

		return TRUE;
  	}

  	
?>

