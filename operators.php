<?php

$a = 35;
$b = 25;

echo "Numbers are $a and $b <br><br>";

echo "Sum is " . ($a + $b) . "<br>";
echo "Difference is " . ($a - $b) . "<br>";
echo "Product is " . ($a * $b) . "<br>";
echo "Division is " . ($a / $b) . "<br>";
echo "Modulus is " . ($a % $b) . "<br><br>";


$x = $a;  
$y = $b;  

echo "Using Assignment Operators:<br>";

$x += $y;  
echo "After x += y → $x <br>";

$x -= $y;  
echo "After x -= y → $x <br>";

$x *= $y;  
echo "After x *= y → $x <br>";

$x /= $y;  
echo "After x /= y → $x <br>";

$x %= $y;  
echo "After x %= y → $x <br>";



$number = 42;  

if ($number >= 1 && $number <= 100 && $number % 2 == 0) {
    echo "$number is between 1 and 100 and even.";
} else {
    echo "$number does not satisfy the condition.";
}



?>
