<!DOCTYPE html>
<html>
<head><title>While Loop Example</title></head>
<body>
    <form method="post">
        Enter a number: <input type="number" name="num" required>
        <input type="submit" value="Show Numbers">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = $_POST['num'];
        $i = 1;

        while ($i <= $num) {
            echo "Number: $i <br>";
            $i++;
        }
    }
    ?>
</body>
</html>
