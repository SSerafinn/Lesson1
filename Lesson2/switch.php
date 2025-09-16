<!DOCTYPE html>
<html>
<head><title>Switch Example</title></head>
<body>
    <form method="post">
        Select a day:
        <select name="day">
            <option>Monday</option>
            <option>Tuesday</option>
            <option>Wednesday</option>
            <option>Thursday</option>
            <option>Friday</option>
            <option>Saturday</option>
            <option>Sunday</option>
        </select>
        <input type="submit" value="Show Message">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $day = $_POST['day'];

        switch ($day) {
            case "Monday":
                echo "<p>Start of the week!</p>";
                break;
            case "Friday":
                echo "<p>Almost weekend!</p>";
                break;
            case "Saturday":
            case "Sunday":
                echo "<p>It's the weekend, enjoy!</p>";
                break;
            default:
                echo "<p>Just another weekday.</p>";
        }
    }
    ?>
</body>
</html>
