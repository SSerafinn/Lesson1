<!DOCTYPE html>
<html>
<head><title>For Loop Star Pattern</title></head>
<body>
    <form method="post">
        Enter number of rows: <input type="number" name="rows" required>
        <input type="submit" value="Print Triangle">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $rows = $_POST['rows'];

        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                echo "* ";
            }
            echo "<br>";
        }
    }
    ?>
</body>
</html>
