<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Registration Page - MiniFacekbook</title>
</head>
<body>
      	<h1>MiniFacebook</h1>


          <form action="addnewuser.php" method="POST" class="form login"> <!--creates a form to gather all information for registering a user-->
                Username: <input type="text" class="text_field" name="username" /> <br>
                Password: <input type="password" class="text_field" name="password" /> <br>
                Confirm Password: <input type="password" class="text_field" name="confirmPassword" /> <br>
                First Name: <input type="text" class="text_field" name="firstName" /> <br>
                Last Name: <input type="text" class="text_field" name="lastName" /> <br>
                Phone Number: <input type="text" class="text_field" name="phoneNumber" /> <br>
                Email: <input type="text" class="text_field" name="email" /> <br>
                <button class="button" type="submit">
                  Create Account
                </button> 
          </form>
	<a href="loginform.php"> Already have an account? Login Here</a>
</body>

</html>
