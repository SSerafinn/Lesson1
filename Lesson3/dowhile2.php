<!DOCTYPE html>
<html>
<head><title>Do-While Practical Example</title></head>
<body>
    <form method="post">
        Enter a positive number: <input type="number" name="num" required>
        <input type="submit" value="Check">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = $_POST['num'];

        do {
            if ($num > 0) {
                echo "<p> $num is a positive number!</p>";
            } else {
                echo "<p> $num is not positive. Try again.</p>";
            }
            break;
        } while ($num <= 0);
    }
    ?>
</body>
</html>
