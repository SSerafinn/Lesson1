<?php include "db_connect.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Students</title></head>
<body>
<h2>Student List</h2>

<?php if (isset($_GET['msg'])): ?>
  <p style="color:green;"><?php echo htmlspecialchars($_GET['msg']); ?></p>
<?php endif; ?>
<?php if (isset($_GET['err'])): ?>
  <p style="color:red;"><?php echo htmlspecialchars($_GET['err']); ?></p>
<?php endif; ?>

<p><a href="create.php">Add Student</a></p>

<?php
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");

echo "<table border='1' cellpadding='6' cellspacing='0'>
<tr>
  <th>ID</th><th>Name</th><th>Age</th><th>Course</th><th>Actions</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
  $id = (int)$row['id'];
  echo "<tr>
          <td>{$row['id']}</td>
          <td>".htmlspecialchars($row['name'])."</td>
          <td>{$row['age']}</td>
          <td>".htmlspecialchars($row['course'])."</td>
          <td>
            <a href='update.php?id=$id'>Edit</a> |
            <a href='delete_process.php?id=$id' onclick='return confirm(\"Delete this student?\")'>Delete</a>
          </td>
        </tr>";
}
echo "</table>";
?>
</body>
</html>
