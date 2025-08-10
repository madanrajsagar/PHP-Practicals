<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Insert data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn->query("INSERT INTO users (name, email) VALUES ('{$_POST['name']}', '{$_POST['email']}')");
    header("Location: pr 15.php");
}

// Retrieve data
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head><title>User Data</title></head>
<body>

<h2>Enter User Data</h2>
<form method="POST">
    Name: <input type="text" name="name" required>
    Email: <input type="email" name="email" required>
    <input type="submit" value="Submit">
</form>

<h2>Stored Users</h2>
<table border="1">
    <tr><th>ID</th><th>Name</th><th>Email</th></tr>
    <?php while ($row = $result->fetch_assoc()) echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>"; ?>
</table>

</body>
</html>
