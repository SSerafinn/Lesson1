<!DOCTYPE html>
<html>
<head><title>If Example</title></head>
<body>
    <form method="post">
        Enter your age: <input type="number" name="age" required>
        <input type="submit" value="Check">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $age = $_POST['age'];

        if ($age >= 18) {
            echo "<p>You are an adult.</p>";
        }
    }
    ?>
</body>
</html>
