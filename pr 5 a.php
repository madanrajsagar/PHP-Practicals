<?php
echo "<b>1. Calculate Length of String</b><br>";
// Define a string
$str = "Hello World!";

// Calculate string length without using strlen()
$length = 0;
while (isset($str[$length])) {
    $length++;
}

echo "String: $str <br>";
echo "Length of string: $length <br>";

echo "<br><b>2. Count Words in String (Without Using Built-in Functions)</b><br>";
// Define a string
$sentence = "PHP is a powerful scripting language";

// Counting words without using str_word_count()
$wordCount = 0;
$isWord = false;

for ($i = 0; isset($sentence[$i]); $i++) {
    if ($sentence[$i] != ' ' && !$isWord) {
        $wordCount++;
        $isWord = true;
    } elseif ($sentence[$i] == ' ') {
        $isWord = false;
    }
}

echo "Sentence: $sentence <br>";
echo "Number of words: $wordCount <br>";
?>
