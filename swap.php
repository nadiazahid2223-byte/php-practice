<?php
$a = 5;
$b = 10;

echo "Before Swap:<br>";
echo "a = $a, b = $b<br>";

// swapping without third variable
$a = $a + $b;
$b = $a - $b;
$a = $a - $b;

echo "<br>After Swap:<br>";
echo "a = $a, b = $b";
?>
