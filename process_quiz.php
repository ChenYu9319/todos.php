<!DOCTYPE html>
<html>
<head>
  <title>Simple Quiz Form</title>
</head>
<body>

	<h1>Simple Quiz</h1>
	<form action="process_quiz.php" method="post">
	  <p>1. What is the capital of France?</p>
	  <input type="radio" name="q1" value="London">
	  <label>London</label><br>
	  <input type="radio" name="q1" value="Paris">
	  <label>Paris</label><br>
	  <input type="radio" name="q1" value="Rome">
	  <label>Rome</label><br>
	
	  <p>2. What is 2 + 2?</p>
	  <input type="radio"name="q2" value="3">
	  <label>3</label><br>
	  <input type="radio"name="q2" value="4">
	  <label>4</label><br>
	  <input type="radio"name="q2" value="5">
	  <label>5</label><br>
	
	  <input type="submit" value="Submit">
	</form>

</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $score = 0;
    $total = 2;

    $answer1 = $_POST['q1'] ?? "Not answered";
    $answer2 = $_POST['q2'] ?? "Not answered";

    $correctAnswer1 = "Paris";
    $correctAnswer2 = "4";

    echo "<h1>Quiz Results</h1>";

    echo "<p>Question 1: Your answer was $answer1.";
    if ($answer1 === $correctAnswer1) {
        echo " <span>Correct!</span></p>";
        $score++;
    } else {
        echo " <span>Incorrect. The correct answer is $correctAnswer1.</span></p>";
    }

    echo "<p>Question 2: Your answer was $answer2.";
    if ($answer2 === $correctAnswer2) {
        echo " <span>Correct!</span></p>";
        $score++;
    } else {
        echo " <span>Incorrect. The correct answer is $correctAnswer2.</span></p>";
    }

    echo "<h3>Total Score: $score / $total</h3>";
}
?>