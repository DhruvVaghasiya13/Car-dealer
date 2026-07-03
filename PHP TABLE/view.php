<?php
require_once("connect.php");
$result = mysqli_query($con,"SELECT * FROM user");
?>
<html>
        <head>
            <title>Homepage</title>
        </head>
        <body>
            <h2>View User</h2>
            <p>
                <a href="add_user.html">Add New Data</a>

            </p>
            <table width='80%' border=1>
                <tr bgcolor='#CCCCCC'>
                    <td>ID</td>
                    <td>First Name</td>
                    <td>Last Name</td>
                    <td>Email</td>
                    <td>Password</td>
                    <td>Image</td>
                </tr>
                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $row['Userid'];?></td>
                        <td><?php echo $row['fname'];?></td>
                        <td><?php echo $row['lname'];?></td>
                        <td><?php echo $row['email'];?></td>
                        <td><?php echo $row['pass'];?></td>
                    <td><?php echo "<img src='photos/".$row['user_image']."'width='100'>";?></td>
                    <?php
                    echo "</tr>";
                }
                ?>
            </table>
        </body>
</html>