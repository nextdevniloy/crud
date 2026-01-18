<?php

$stu_name = $_POST['sname'];
$stu_address = $_POST['saddress'];
$stu_class =  $_POST['class'] ?? "";
$stu_phone = $_POST['sphone'];


if (empty($stu_name) || empty($stu_address) || empty($stu_class) || empty($stu_phone)) {
    echo "<p style='color:red'>Error: All fields are required!</p>";
    echo "<p style='color:green'>Please go back and fill the form correctly.</p>";
    header("Refresh: 2; url=add.php");
}else {

    $conn = mysqli_connect("localhost", "root", "", "crud") or die("Connection Failed!");
    $sql = "INSERT INTO student(sname, saddress, sclass, sphone)
    VALUES('{$stu_name}', '{$stu_address}', '{$stu_class}', '{$stu_phone}')";

    if (mysqli_query($conn,$sql)) {
        header("Location: https://localhost/crud/index.php");
        exit();
    }else {
        echo "Query Unsuccessful!";
    }

    mysqli_close($conn);
}
 
?>