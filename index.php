<?php

	$lifetime = 15*60;
	$path = "/minifacebook";
	$domain = "172.16.74.22";
	$secure = TRUE;
	$httponly = TRUE;
	session_set_cookie_params($lifetime, $path, $domain, $secure, $httponly);
	session_start();//creates php session
	$mysqli = new mysqli ("localhost","admin", "student", "team_project");
	

	$rand= bin2hex(openssl_random_pseudo_bytes(16));//generates csrf token
	$_SESSION["nocsrftoken"]=$rand;
	
	$username =$_POST["username"];
	$password =$_POST["password"]; 
	if(isset($_POST["username"]) and isset($_POST["password"]) ){ 
		if (secureCheckLogin($_POST["username"],$_POST["password"])) {//calls secureCheckLogin to validate the credentials
			$_SESSION["logged"] = TRUE;
			$_SESSION["username"] = $_POST["username"];
			$_SESSION["browser"]= $_SERVER["HTTP_USER_AGENT"];
	
		}else{
			echo "<script>alert('Invalid username/password');</script>";
			session_destroy();
			header("Refresh:0; url=loginform.php");
			die();
		}
	
	}
	
	if(!isset($_SESSION["logged"]) or $_SESSION["logged"] !=TRUE){//checks to see if user is logged in 
		echo "<script>alert('You have not logged in. Please login first.');</script>";
		header("Refresh:0; url=loginform.php");
		die();
	}
	if($_SESSION["browser"] !=$_SERVER["HTTP_USER_AGENT"]){//checks for session hijacking
		echo "<script>alert('Session hijacking detected.')</script>";
		header("Refresh:0; url=loginform.php");
		die();
	}
	
  	
  	function secureCheckLogin($username, $password) {
  		global $mysqli;
		$prepared_sql= "SELECT * FROM users WHERE username=? and password=md5(?);";//sql function to check credentials
		
		if(!$stmt = $mysqli->prepare($prepared_sql))
			echo "Prepared statement error";
		$stmt->bind_param("ss", $username,$password);
		if(!$stmt->execute()){
		 echo "Execute Error";
		}
		 		 
		$result = $stmt->get_result();
		
		if($result->num_rows==1){//if a match is found, true is returned
			return TRUE;
		}
		return FALSE;
  	}
  	
  	
?>
<head>
	<title>Home Page</title>
</head>
<h2> Welcome <?php echo htmlentities ($_SESSION['username']); ?> !</h2>

<?php 
	require "database.php";
	if(checkForSuperUser($_SESSION['username'])){//checks to see if account is a superuser account, function is in database.php
		echo '<a href = "viewlistofusers.php"> View List of Users</a>';
	}
?>
<br>
<br>
<a href="postform.php">Create Post</a> | <a href="changepasswordform.php">Change Password</a> | <a href="logout.php">Logout</a> 
<br>
<br>

<?php
	
	$mysqli = new mysqli ("localhost","admin", "student", "team_project");//admin account to access table of posts
	$mysqli2 = new mysqli ("localhost", "manager", "students", "team_project");//admin account to access table of comments

	
	$prepared_sql = "SELECT title, content, username FROM posts;";
	if(!$stmt = $mysqli->prepare($prepared_sql))
	{
		echo "prepared statement error.";
	}

	if(!$stmt->execute()) echo "execute failed";
	$title=NULL;
	$content=NULL;
	$username=NULL;
	
	if(!$stmt->bind_result($title, $content, $username)){
	 echo "Binding failed";
	}
	

	$num_rows=0;
	while($stmt->fetch()){//while there still is posts to print
	
		echo htmlentities($title) . " by " . htmlentities($username) . "<br>\n" . htmlentities($content) . " <br><br>\n";

		if($_SESSION['username'] == $username){
		
		?>
			<form action="editpostform.php" method="POST" style="display:inline;">
				<input type="hidden" name="title" value="<?php echo htmlentities($title); ?>" />
				<input type="hidden" name="content" value="<?php echo htmlentities($content); ?>" />
				<input type="hidden" name="username" value="<?php echo htmlentities($username); ?>" />
				<button type="submit">EDIT</button>
			</form>
			<br>
			<br>
		<?php
		}
		
		$prepared_sql1 = "SELECT title, comment, username1 FROM comment;";
		if(!$stmt1 = $mysqli2->prepare($prepared_sql1)) {
			echo "prepared statement error";
		}
	
		if(!$stmt1->execute()) echo "execute failed";
	
			$title1=NULL;
			$comment=NULL;
			$username1=NULL;

	
			if(!$stmt1->bind_result($title1, $comment, $username1)){
				echo "Binding failed";
	}
		while($stmt1->fetch()){//runs through every comment and matches the title with the title of the post
			if($title1==$title){
			echo htmlentities($username1) . ": " . htmlentities($comment) . "<br>\n";
			
			}

		}
			?>
		
			<form action="comment.php" method="POST" class="form login">  <!--creates a form for comments under each post-->
                	<input type="hidden" name="title"value= "<?php echo htmlentities($title ?? '');?>" > <!--hides the title that is sent to be stored with the comment--> 
                	<input type="hidden" name="username" value = "<?php echo $_SESSION["username"];?>"
                	
                	<br>
                	<input type= "hidden" name="nocsrftoken" value="<?php echo $rand; ?>" />
               		Comment: <input type="text" class="text_field" name="comment" /> <br>
               
                	<button class="button" type="submit">
                
                 	 Comment
                	</button>
          		</form>
		
			<?php

			$num_rows++;
		}
?>
