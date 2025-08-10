<!DOCTYPE html>
<html lang="en">
<head>
    <title>Form Validation</title>
    <style>.error { color: red; }</style>
</head>
<body>

    <?php
    $name = $email = $age = $gender = "";
    $nameErr = $emailErr = $ageErr = $genderErr = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars($_POST["name"]);
        $email = htmlspecialchars($_POST["email"]);
        $age = htmlspecialchars($_POST["age"]);
        $gender = $_POST["gender"] ?? "";

        $nameErr = empty($name) || !preg_match("/^[a-zA-Z ]*$/", $name) ? "Valid name required" : "";
        $emailErr = empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) ? "Valid email required" : "";
        $ageErr = empty($age) || !is_numeric($age) || $age <= 0 ? "Valid age required" : "";
        $genderErr = empty($gender) ? "Gender required" : "";
    }
    ?>

    <form method="post">
        Name: <input type="text" name="name" value="<?= $name; ?>"> <span class="error"><?= $nameErr; ?></span><br>
        Email: <input type="text" name="email" value="<?= $email; ?>"> <span class="error"><?= $emailErr; ?></span><br>
        Age: <input type="text" name="age" value="<?= $age; ?>"> <span class="error"><?= $ageErr; ?></span><br>
        Gender: 
        <input type="radio" name="gender" value="Male" <?= ($gender == "Male") ? "checked" : ""; ?>> Male
        <input type="radio" name="gender" value="Female" <?= ($gender == "Female") ? "checked" : ""; ?>> Female
        <span class="error"><?= $genderErr; ?></span><br>
        <button type="submit">Submit</button>
    </form>

</body>
</html>
