<!DOCTYPE html>
<html>
<head><title>Do-While Loop Example</title></head>
<body>
    <form method="post">
        Enter a starting number: <input type="number" name="start" required>
        <input type="submit" value="Run Loop">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $start = $_POST['start'];
        $i = $start;

        echo "<h3>Counting from $start up to 10:</h3>";

        do {
            echo "Number: $i <br>";
            $i++;
        } while ($i <= 10);
    }
    ?>
</body>
</html>
