<?php
include 'header.php';
?>
<div id="main-content">
    <h2>All Records</h2>

    <?php
    
    include_once "db.php";
    $sql = "SELECT * FROM student JOIN studentclass ON student.sclass = studentclass.cid";
    $student = mysqli_query($conn, $sql) or die("Query Unsuccessfully");

    if (mysqli_num_rows($student) > 0) {
        
    ?>

    <table cellpadding="8px">
        <thead>
        <th>Id</th>
        <th>Name</th>
        <th>Address</th>
        <th>Class</th>
        <th>Phone</th>
        <th>TimeStamp</th>
        <th>Action</th>
        </thead>
        <tbody>

        <?php while ($row = mysqli_fetch_array($student)) { ?>

            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['sname'] ?></td>
                <td><?= $row['saddress'] ?></td>
                <td><?= $row['cname'] ?></td>
                <td><?= $row['sphone'] ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                <a href='edit.php?id=<?= $row['id'] ?>'>Edit</a>
                <a href='delete-inline.php?id=<?= $row['id'] ?>'>Delete</a>
                </td>
            </tr>                

        <?php } ?>

        </tbody>
    </table>

    <?php 
    } else {
        echo "<h2>No Record Found!</h2>";
    } 
        mysqli_close($conn);

    ?>

</div>
</div>
</body>
</html>
