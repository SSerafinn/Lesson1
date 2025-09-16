<?php
include "db_connect.php";

if (!isset($_GET['id'])) {
  header("Location: index.php?err=Missing ID");
  exit;
}
$id = (int)$_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";


if (mysqli_query($conn, $sql)) {
  header("Location: index.php?msg=Student deleted successfully");
  exit;
} else {
  $err = urlencode("Error deleting student: " . mysqli_error($conn));
  header("Location: index.php?err=$err");
  exit;
}
