<?php
  // Declare variables
  $a = 10;
  $b = 5;

  // Arithmetic Operators
  $sum = $a + $b;
  $difference = $a - $b;
  $product = $a * $b;
  $quotient = $a / $b;
  $modulus = $a % $b;

  // Comparison Operators
  $is_equal = ($a == $b);
  $is_greater = ($a > $b);
  
  // Logical Operators
  $logical_and = ($a > 5 && $b < 10);
  $logical_or = ($a < 5 || $b < 10);

  // Output the results
  echo "Sum: $sum <br>";
  echo "Difference: $difference <br>";
  echo "Product: $product <br>";
  echo "Quotient: $quotient <br>";
  echo "Modulus: $modulus <br><br>";

  echo "Is Equal: " . ($is_equal ? "True" : "False") . "<br>";
  echo "Is Greater: " . ($is_greater ? "True" : "False") . "<br><br>";

  echo "Logical AND (a > 5 && b < 10): " . ($logical_and ? "True" : "False") . "<br>";
  echo "Logical OR (a < 5 || b < 10): " . ($logical_or ? "True" : "False") . "<br>";
?>
