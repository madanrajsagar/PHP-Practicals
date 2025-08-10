<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Insert data
if (isset($_POST["add"])) {
    $conn->query("INSERT INTO users (name, email) VALUES ('{$_POST['name']}', '{$_POST['email']}')");
    header("Location: pr 16.php");
}

// Update data
if (isset($_POST["update"])) {
    $conn->query("UPDATE users SET name='{$_POST['name']}', email='{$_POST['email']}' WHERE id={$_POST['id']}");
    header("Location: pr 16.php");
}

// Delete data
if (isset($_GET["delete"])) {
    $conn->query("DELETE FROM users WHERE id={$_GET['delete']}");
    header("Location: pr 16.php");
}

// Retrieve data
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head><title>CRUD App</title></head>
<body>

<h2>Enter / Update User Data</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= isset($_GET['edit']) ? $_GET['edit'] : '' ?>">
    Name: <input type="text" name="name" value="<?= isset($_GET['name']) ? $_GET['name'] : '' ?>" required>
    Email: <input type="email" name="email" value="<?= isset($_GET['email']) ? $_GET['email'] : '' ?>" required>
    <input type="submit" name="<?= isset($_GET['edit']) ? 'update' : 'add' ?>" value="<?= isset($_GET['edit']) ? 'Update' : 'Submit' ?>">
</form>

<h2>Stored Users</h2>
<table border="1">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a href="pr 16.php?edit=<?= $row['id'] ?>&name=<?= $row['name'] ?>&email=<?= $row['email'] ?>">Edit</a> |
                <a href="pr 16.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
