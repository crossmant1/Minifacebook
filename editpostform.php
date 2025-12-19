<?php
	require "session_auth.php";
	$rand= bin2hex(openssl_random_pseudo_bytes(16));
	$_SESSION["nocsrftoken"]=$rand;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Post - MiniFacekbook</title>
</head>
<body>
      	<h1>Edit Post</h1>

<?php
 
?>
          <form action="editpost.php" method="POST">
            <input type="hidden" name="original_title" value="<?php echo htmlentities($_POST['title']); ?>"/>
            <input type="hidden" name="username" value="<?php echo htmlentities($_SESSION['username']); ?>"/>
            <input type="hidden" name="nocsrftoken" value="<?php echo htmlentities($_SESSION['nocsrftoken']); ?>"/>
            New Title: <input type="text" name="new_title" value="<?php echo htmlentities($_POST['title']); ?>" /><br>
            New Content:<br>
            <textarea name="content" rows="5" cols="50"><?php echo htmlentities($_POST['content']); ?></textarea><br>
            <button type="submit">Update Post</button>
          </form>
          
          <!-- <a href="index.php"> Go Back</a> -->

</body>

</html>
