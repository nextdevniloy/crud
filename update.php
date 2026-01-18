<?php include 'header.php'; ?>
<div id="main-content">
    <h2>Edit Record</h2>
    <form class="post-form" action="" method="post">
        <div class="form-group">
            <label>Id</label>
            <input type="text" name="sid" />
        </div>
        <input class="submit" type="submit" name="showbtn" value="Show" />
    </form>

    <?php 

    if (isset($_POST['showbtn'])) {

    $stu_id = $_POST['sid'];
    $conn = mysqli_connect("localhost", "root", "", "crud") or die("Connection Failed!");
    $sql = "SELECT * FROM student WHERE id= {$stu_id}";
    $student = mysqli_query($conn, $sql) or die("Query Unsuccessfully");

    if (mysqli_num_rows($student) > 0) {
        while ($row = mysqli_fetch_array($student)) {
    
    ?>

    <form class="post-form" action="updatedata.php" method="post">
        <div class="form-group">
            <label for="">Name</label>
            <input type="hidden" name="sid"  value="<?= $row['id'] ?>" />
            <input type="text" name="sname" value="<?= $row['sname'] ?>" />
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="saddress" value="<?= $row['saddress'] ?>" />
        </div>
        <div class="form-group">
        <label>Class</label>
        <?php 
             include_once "db.php";
             $sql = "SELECT * FROM studentclass";
             $student1 = mysqli_query($conn, $sql) or die("Query Unsuccessfully");

            if (mysqli_num_rows($student1) > 0) {
                
             echo '<select name="sclass">';
             while ($row1 = mysqli_fetch_array($student1)) {

             if ($row['sclass'] == $row1['cid']) {
                $selected = "selected";
             }else {
                $selected="";
             }

             echo "<option {$selected} value='{$row1['cid']}'>{$row1['cname']}</option>";
             
             }
             echo "</select>";
            }

            ?>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="sphone" value="<?= $row['sphone'] ?>" />
        </div>
    <input class="submit" type="submit" value="Update"  />
    </form>

    <?php
    }
    }
    }
    ?>
</div>
</div>
</body>
</html>
