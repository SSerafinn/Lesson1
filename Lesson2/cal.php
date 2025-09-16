<!DOCTYPE html>
<html>
<head>
    <title>PHP Calculator</title>
    <!--style>
        @import url('https://fonts.cdnfonts.com/css/brass-mono-comfortable');
        body {
            font-family: 'Brass Mono Comfortable', sans-serif;;
            text-align: center;
            margin-top: 50px;
        }
        form {
            display: inline-block;
            padding: 20px;
            border: 2px solid #333;
            border-radius: 10px;
        }
        input[type="number"] {
            padding: 5px;
            margin: 10px;
        }
        input[type="submit"] {
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background: #333;
            color: white;
        }
        .result {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            color: darkblue;
        }
    </style-->
</head>
<body>

<form method="post">
    <input type="number" name="num1" step="any" required placeholder="Enter first number">
    <br>
    <input type="number" name="num2" step="any" required placeholder="Enter second number">
    <br><br>
    <input type="submit" name="operation" value="Add">
    <input type="submit" name="operation" value="Subtract">
    <input type="submit" name="operation" value="Multiply">
    <input type="submit" name="operation" value="Divide">
</form>

<div class="result">
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];

    switch ($operation) {
        case "Add":
            $result = $num1 + $num2;
            echo "Result: $num1 + $num2 = $result";
            break;
        case "Subtract":
            $result = $num1 - $num2;
            echo "Result: $num1 - $num2 = $result";
            break;
        case "Multiply":
            $result = $num1 * $num2;
            echo "Result: $num1 × $num2 = $result";
            break;
        case "Divide":
            if ($num2 != 0) {
                $result = $num1 / $num2;
                echo "Result: $num1 ÷ $num2 = $result";
            } else {
                echo "Error: Division by zero!";
            }
            break;
    }
}
?>
</div>

</body>
</html>
