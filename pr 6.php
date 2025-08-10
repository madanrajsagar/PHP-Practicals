<?php
echo "<b>1. Simple Function</b><br>";

// Simple Function (No Parameters)
function greet() {
    echo "Hello, Welcome to PHP Functions!<br>";
}

// Calling the Simple Function
greet();

echo "<br><b>2. Parameterized Function</b><br>";

// Parameterized Function (Accepts Arguments)
function addNumbers($num1, $num2) {
    $sum = $num1 + $num2;
    echo "The sum of $num1 and $num2 is: $sum <br>";
}

// Calling the Parameterized Function
addNumbers(10, 20);
addNumbers(5, 15);
?>
