<?php include 'header.php'; 

if (isset($_POST['deletebtn'])) {
    
include_once "db.php";
$stu_id = $_POST['id'];
$sql = "DELETE FROM student WHERE id = {$stu_id}"; 
$student = mysqli_query($conn, $sql) or die("Query Unsuccessfully");

header("Location: https://localhost/crud/index.php");

mysqli_close($conn);
}

?>


<div id="main-content">
    <h2>Delete Record</h2>
    <form class="post-form" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
        <div class="form-group">
            <label>Id</label>
            <input type="text" name="id" />
        </div>
        <input class="submit" type="submit" name="deletebtn" value="Delete" />
    </form>
</div>
</div>
</body>
</html>
