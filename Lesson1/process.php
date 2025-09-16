<?php
// process.php

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Retrieve and sanitize input
    $fullname = sanitizeInput($_POST["fullname"] ?? "");
    $email = filter_var($_POST["email"] ?? "", FILTER_SANITIZE_EMAIL);
    $age = filter_var($_POST["age"] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $gender = sanitizeInput($_POST["gender"] ?? "");
    $interests = $_POST["interests"] ?? [];
    $country = sanitizeInput($_POST["country"] ?? "");
    $comments = sanitizeInput($_POST["comments"] ?? "");
    
    // Validate input
    $errors = [];
    
    if (empty($fullname)) {
        $errors[] = "Name is required";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if ($age < 1 || $age > 100) {
        $errors[] = "Age must be between 1 and 100";
    }
    
    // Display results or errors
    if (empty($errors)) {
        echo "<h2>Registration Successful!</h2>";
        echo "Name: " . htmlspecialchars($fullname) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Age: " . $age . "<br>";
        echo "Gender: " . htmlspecialchars($gender) . "<br>";
        echo "Interests: " . implode(", ", array_map('htmlspecialchars', $interests)) . "<br>";
        echo "Country: " . htmlspecialchars($country) . "<br>";
        echo "Comments: " . nl2br(htmlspecialchars($comments)) . "<br>";
    } else {
        echo "<h2>Errors:</h2>";
        foreach ($errors as $error) {
            echo "• " . $error . "<br>";
        }
        echo '<a href="form.html">Go back</a>';
    }
}

// Sanitization function
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>