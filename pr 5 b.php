<?php
// Define a sample string
$str = "Hello, PHP World!";

// 1. String Length
echo "<b>1. String Length:</b> " . strlen($str) . "<br>";

// 2. Count the number of words
echo "<b>2. Word Count:</b> " . str_word_count($str) . "<br>";

// 3. Reverse a string
echo "<b>3. Reversed String:</b> " . strrev($str) . "<br>";

// 4. Convert to Uppercase
echo "<b>4. Uppercase String:</b> " . strtoupper($str) . "<br>";

// 5. Convert to Lowercase
echo "<b>5. Lowercase String:</b> " . strtolower($str) . "<br>";
?>