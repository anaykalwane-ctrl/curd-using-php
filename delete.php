<?php
include 'connect.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM student WHERE `sr/no`=$id");

header("Location: first.php");
?>
