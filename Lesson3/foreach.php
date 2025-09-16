<!DOCTYPE html>
<html>
<head><title>Foreach Loop Example</title></head>
<body>
    <form method="post">
        <input type="submit" name="show" value="Show Fruits">
    </form>

    <?php
    if (isset($_POST['show'])) {
        $fruits = ["Apple", "Banana", "Mango", "Orange", "Lychee"];

        foreach ($fruits as $fruit) {
            echo $fruit . "<br>";
        }
    }
    ?>
</body>
</html>
