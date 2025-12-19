<?php
	//csrf and session hijacking protection
	require "session_auth.php";
	$rand= bin2hex(openssl_random_pseudo_bytes(16));
	$_SESSION["nocsrftoken"]=$rand;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Change Password</title>
</head>
<body>
      	<h1>Change Password Form</h1>

          <form action="changepassword.php" method="POST" class="form login"><!--//creates form-->
                Username:<!--input type="text" class="text field" name="username" /-->
                	<?php echo htmlentities($_SESSION["username"]);?> <!--gets the username from the session-->
                	<br>
                	<input type= "hidden" name="nocsrftoken" value="<?php echo $rand; ?>" />
                New password: <input type="password" class="text_field" name="newpassword" /> <br>
                Confirm new password: <input type="password" class="text_field" name="confirmPassword" /> <br>
                <button class="button" type="submit">
                
                  Change Password
                </button>
          </form>
		<a href="index.php"> Go Back</a>
</body>
</html>

