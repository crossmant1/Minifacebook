<?php
	require "session_auth.php";
	$rand= bin2hex(openssl_random_pseudo_bytes(16));
	$_SESSION["nocsrftoken"]=$rand;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Create Post - MiniFacekbook</title>
</head>
<body>
      	<h1>Create Post</h1>

<?php
 
?>
          <form action="post.php" method="POST" class="form login"> <!--form to create a post-->
                Title: <input type="text" class="text_field" name="title" /> <br>
                <input type= "hidden" name="nocsrftoken" value="<?php echo $rand; ?>" />
                Content: <input type="text" class="text_field" name="content" /> <br>
                <button class="button" type="submit">
                  Create Post
                </button> 
          </form>
          
          <a href="index.php"> Go Back</a>

</body>

</html>
