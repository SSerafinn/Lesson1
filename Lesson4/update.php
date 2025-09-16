<?php
include "db_connect.php";
if (!isset($_GET['id'])) { 
    header("Location: index.php?err=Missing ID"); exit; 
}
$id = (int)$_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if (!$row) { 
    header("Location: index.php?err=Student not found"); exit; 
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
<h2>Edit Student</h2>

<form method="post" action="update_process.php">
  <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
  Name: <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required><br><br>
  Age: <input type="number" name="age" min="1" value="<?php echo (int)$row['age']; ?>" required><br><br>
  Course: <input type="text" name="course" value="<?php echo htmlspecialchars($row['course']); ?>" required><br><br>
  <button type="submit">Update</button>
  <a href="index.php">Cancel</a>
</form>

</body>
</html>
