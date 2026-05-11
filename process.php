<?php
  // 1. Get the number from the form
  $number = $_POST['user_num'];

  // 2. Calculate the square (number × itself)
  $result = $number * $number;

  // 3. Show the result
  echo "<h1>Calculation Result</h1>";
  echo "<p>The square of $number is: <b>$result</b></p>";
  echo '<br><a href="index.php">Go Back</a>';
?>