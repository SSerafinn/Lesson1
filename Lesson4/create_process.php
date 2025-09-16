<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name   = $_POST['name'];
  $age    = (int)$_POST['age'];
  $course = $_POST['course'];

  $sql = "INSERT INTO students (name, age, course) VALUES ('$name', $age, '$course')";
  if (mysqli_query($conn, $sql)) {
    header("Location: index.php?msg=Student added successfully");
    exit;
  } else {
    $err = urlencode("Error adding student: " . mysqli_error($conn));
    header("Location: index.php?err=$err");
    exit;
  }
} else {
  header("Location: index.php");
  exit;
}
