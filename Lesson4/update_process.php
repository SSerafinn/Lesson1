<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $id     = (int)$_POST['id'];
  $name   = mysqli_real_escape_string($conn, $_POST['name']);
  $age    = (int)$_POST['age'];
  $course = mysqli_real_escape_string($conn, $_POST['course']);

  $sql = "UPDATE students SET name='$name', age=$age, course='$course' WHERE id=$id";
  if (mysqli_query($conn, $sql)) {
    header("Location: index.php?msg=Student updated successfully");
    exit;
  } else {
    $err = urlencode("Error updating student: " . mysqli_error($conn));
    header("Location: index.php?err=$err");
    exit;
  }
} else {
  header("Location: index.php");
  exit;
}
