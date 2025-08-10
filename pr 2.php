<?php
// Using If statement
$age = 18;
echo "Using If Statement:<br>";
if ($age >= 18) {
    echo "You are eligible to vote.<br>";
}

echo "<br>Using If-Else Statement:<br>";
// Using If-Else statement
$number = 10;
if ($number % 2 == 0) {
    echo "$number is an Even number.<br>";
} else {
    echo "$number is an Odd number.<br>";
}

echo "<br>Using Switch Statement:<br>";
// Using Switch statement
$day = "Monday";

switch ($day) {
    case "Monday":
        echo "Start of the workweek.<br>";
        break;
    case "Friday":
        echo "Weekend is near.<br>";
        break;
    case "Sunday":
        echo "It's a holiday!<br>";
        break;
    default:
        echo "It's a regular day.<br>";
}
?>
