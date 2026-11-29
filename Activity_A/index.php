<!DOCTYPE html>
<html>
<head>
    <title>PHP Calculation Tutorial</title>
</head>
<body>

<?php include 'calc_logic.php'; ?>

<h1>Calculation Results</h1>

<p>Value 1: <?php echo $val1; ?></p>
<p>Value 2: <?php echo $val2; ?></p>

<ul>
    <li>Sum (+): <?php echo $sum; ?></li>
    <li>Difference (-): <?php echo $diff; ?></li>
    <li>Product (*): <?php echo $product; ?></li>
    <li>Division (/): <?php echo $div; ?></li>
    <li>Modulus (%): <?php echo $rem; ?></li>
</ul>

<p>Total after assignment: <?php echo $total; ?></p>

</body>
</html>
