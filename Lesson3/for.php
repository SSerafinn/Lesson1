<!DOCTYPE html>
<html>
<head><title>For Loop Example</title></head>
<body>
    <form method="post">
        Enter a number: <input type="number" name="table" required>
        <input type="submit" value="Show Table">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $table = $_POST['table'];

        for ($i = 1; $i <= 10; $i++) { // for(Intialization, Condition,Increment/Decrement)
            $result = $table * $i;
            echo "$table × $i = $result <br>";
        }
    }
    ?>
</body>
</html>
