<?php

$number = $_POST['user_num'];

$result = $number * $number;

echo "<h1>Calculation Result</h1>";
echo "<p>The square of $number is: <b>$result</b></p>";
echo '<a href="index.php">Go Back</a>';
?>
 