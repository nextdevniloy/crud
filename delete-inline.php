<?php

$stu_id = $_GET['id'];

include_once "db.php";
$sql = "DELETE FROM student WHERE id = {$stu_id}"; 
$student = mysqli_query($conn, $sql) or die("Query Unsuccessfully");

header("Location: https://localhost/crud/index.php");

mysqli_close($conn);


?>