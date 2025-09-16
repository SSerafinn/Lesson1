<!DOCTYPE html>
<html>
<head><title>If-Else</title></head>
<body>
    <form method="post">
        Enter your score: <input type="number" name="score" required>
        <input type="submit" value="Check">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $score = $_POST['score'];

        if ($score >= 75) {
            echo "<p>Congratulations! You passed!</p>";
        } else {
            echo "<p>Sorry, you failed.</p>";
        }
    }
    ?>
</body>
</html>