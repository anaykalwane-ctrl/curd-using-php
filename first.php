<?php
if (isset($_GET['msg']) && $_GET['msg'] == 'success') {
    echo "<p style='color:green;'>Inserted Successfully</p>";
}
?>

<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
</head>
<body>

<h2>Add Student</h2>
<form action="insert.php" method="post">
    Name: <input type="text" name="name" required>
    Roll No: <input type="number" name="rollno" required>
    City: <input type="text" name="city" required>
    <button type="submit">Add</button>
</form>

<hr>

<h2>Student List</h2>
<table border="1" cellpadding="10">

    <th>Sr No</th>
    <th>Name</th>
    <th>Roll No</th>
    <th>City</th>
    <th>Action</th>
<

<?php
$result = mysqli_query($conn, "SELECT * FROM student");

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $row['sr/no'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['rollno'] ?></td>
    <td><?= $row['city'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['sr/no'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['sr/no'] ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
