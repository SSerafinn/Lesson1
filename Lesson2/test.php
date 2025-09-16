<!DOCTYPE html>
<html>
<head><title>Testing Lang</title></head>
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

        switch ($day){
            case "Monday":
                echo "Monday na naman";
                break;
            case "Saturday":
            case "Sunday":
                echo "Weekends Na";
                break;
            default:
                echo "Any day of the week";
        }


    }

    ?>
</body>
</html>

<!--
==  if the two value
=== value and the data type
>
<
<=
>=
!=