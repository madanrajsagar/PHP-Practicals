<?php
echo "<b>1. Indexed Array</b><br>";
// Creating an Indexed Array
$fruits = array("Apple", "Banana", "Cherry", "Mango");

// Accessing elements
echo "First fruit: " . $fruits[0] . "<br>";

// Looping through Indexed Array
foreach ($fruits as $fruit) {
    echo "Fruit: $fruit <br>";
}

echo "<br><b>2. Associative Array</b><br>";
// Creating an Associative Array
$student = array("name" => "John", "age" => 20, "course" => "Computer Science");

// Accessing elements
echo "Student Name: " . $student["name"] . "<br>";

// Looping through Associative Array
foreach ($student as $key => $value) {
    echo "$key: $value <br>";
}

echo "<br><b>3. Multidimensional Array</b><br>";
// Creating a Multidimensional Array
$students = array(
    array("John", 20, "Computer Science"),
    array("Alice", 22, "Mathematics"),
    array("Bob", 21, "Physics")
);

// Accessing elements
echo "First Student Name: " . $students[0][0] . "<br>";

// Looping through Multidimensional Array
foreach ($students as $student) {
    echo "Name: " . $student[0] . ", Age: " . $student[1] . ", Course: " . $student[2] . "<br>";
}
?>
