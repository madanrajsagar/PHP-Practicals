<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Form Controls</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            width: 50%;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background: #f9f9f9;
        }
        label {
            font-weight: bold;
        }
        select, input, button {
            margin: 10px 0;
            padding: 5px;
        }
    </style>
</head>
<body>

    <h2>PHP Form with List Box, Combo Box, and Hidden Field</h2>
    <form action="" method="post">
        <!-- List Box (Multiple Selection) -->
        <label for="languages">Select Programming Languages:</label>
        <select id="languages" name="languages[]" multiple size="3">
            <option value="PHP">PHP</option>
            <option value="Java">Java</option>
            <option value="Python">Python</option>
            <option value="C++">C++</option>
        </select><br><br>

        <!-- Combo Box (Dropdown) -->
        <label for="country">Select Country:</label>
        <select id="country" name="country">
            <option value="India">India</option>
            <option value="USA">USA</option>
            <option value="UK">UK</option>
            <option value="Canada">Canada</option>
        </select><br><br>

        <!-- Hidden Field -->
        <input type="hidden" name="user_id" value="12345">

        <!-- Submit Button -->
        <button type="submit">Submit</button>
    </form>

</body>
</html>
