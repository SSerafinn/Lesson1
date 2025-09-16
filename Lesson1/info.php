
<!DOCTYPE html>
<html>
<body>
    <h1>My First PHP Page</h1>
    <?php
        $name = "Ariana"; //String
        $age = 20; //Integer
        $enrolled = true; //Booleans
        $grade = 91.7; //Float
        $teacher = null; //Null
        $subject = ["prog", "dsa", "pe"]; //Arrays

        echo "Name: ".$name."<br>";
        echo "Age: ".$age."<br>";
        echo "Grade: ". $grade."<br>";
        echo "Status: ".$enrolled."<br>";
        echo "Null: ".$teacher."<br>";
        echo "Subject: ".$subject[0]."<br>";


        $a = 5; $b = 8;

        echo $a + $b. "<br>";
        echo $a - $b. "<br>";
        echo $a / $b. "<br>";
        echo $a * $b. "<br>";
        echo $a ** $b. "<br>";
        echo $a % $b. "<br>";



    ?>
</body>
</html>