<?php 
$s_id = $_POST['sid'];
$stu_name = $_POST['sname'];
$stu_address = $_POST['saddress'];
$stu_class =  $_POST['sclass'] ?? "";
$stu_phone = $_POST['sphone'];


include_once "db.php";
$stu_class = (int)$stu_class; 
$s_id    = (int)$s_id;
$sql= "UPDATE student SET sname = '{$stu_name}', saddress = '{$stu_address}', sclass = '{$stu_class}', sphone = '{$stu_phone}' WHERE id = '{$s_id}'";
$student = mysqli_query($conn,$sql) or die("Query Unsuccessfully");

header("Location: https://localhost/crud/index.php");
mysqli_close($conn);

?>