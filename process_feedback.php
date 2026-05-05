<!DOCTYPE html>
<html>
<head>
  <title>Feedback Form</title>
</head>
<body>

	<h1>Feedback Form</h1>
	<form action="process_feedback.php" method="post">
	  <label for="name">Name (optional):</label>
	  <input type="text" id="name" name="name"><br><br>
	
	  <label for="email">Email (optional):</label>
	  <input type="email" id="email" name="email"><br><br>
	
	  <label for="comments">Comments (required):</label>
	  <textarea id="comments" name="comments" rows="4" cols="50" required></textarea><br><br>
	
	  <input type="submit" value="Submit">
	</form>

</body>
</html>
<?php

	$name = isset($_POST['name']) ? $_POST['name'] : null;
	$email = isset($_POST['email']) ? $_POST['email'] : null ;
	$comments = isset($_POST['comments']) ? $_POST['comments'] : null;

	echo "Thank you for your feedback! Here is the submitted data:";
	echo "<br/>";
	echo "Name: " . $name;
	echo "<br/>";
	echo "Email: " . $email;
	echo "<br/>";
	echo "Comments" . $comments;
?>