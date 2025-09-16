<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
<h2>Add Student</h2>

<form method="post" action="create_process.php">
  Name: <input type="text" name="name" required><br><br>
  Age: <input type="number" name="age" min="1" required><br><br>
  Course: <input type="text" name="course" required><br><br>
  <button type="submit">Save</button>
  <a href="index.php">Cancel</a>
</form>

</body>
</html>
