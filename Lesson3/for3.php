<!DOCTYPE html>
<html>
<head>
    <title>For Loop Visualizer</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        .step { margin: 10px auto; padding: 10px; border: 1px solid #333; width: 50%; }
        .star { color: darkblue; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Star Triangle Visualizer</h2>
    <form method="post">
        Enter number of rows: <input type="number" name="rows" required>
        <input type="submit" value="Visualize">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $rows = $_POST['rows'];
        echo "<h3>Visualization for $rows rows</h3>";

        for ($i = 1; $i <= $rows; $i++) {
            echo "<div class='step'>";
            echo "<strong>Outer Loop (i = $i)</strong><br>";

            for ($j = 1; $j <= $i; $j++) {
                echo "Inner Loop (j = $j) → <span class='star'>*</span><br>";
            }

            echo "<em>Row $i complete → Printed $i stars</em>";
            echo "</div>";
        }
    }
    ?>
</body>
</html>
