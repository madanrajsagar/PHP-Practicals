<?php
echo "Using While Loop:<br>";
// Using While loop
$i = 1;
while ($i <= 5) {
    echo "Number: $i <br>";
    $i++;
}

echo "<br>Using Do-While Loop:<br>";
// Using Do-While loop
$j = 1;
do {
    echo "Number: $j <br>";
    $j++;
} while ($j <= 5);

echo "<br>Using For Loop:<br>";
// Using For loop
for ($k = 1; $k <= 5; $k++) {
    echo "Number: $k <br>";
}

echo "<br>Using Foreach Loop:<br>";
// Using Foreach loop
$fruits = array("Apple", "Banana", "Cherry", "Mango");
foreach ($fruits as $fruit) {
    echo "Fruit: $fruit <br>";
}
?>
