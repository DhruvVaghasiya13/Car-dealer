<?php
require_once("connect.php");

if(isset($_POST['submit']))
{
    $fname=$_POST["fname"];
    $lname=$_POST["lname"];
    $email=$_POST["email"];
    $pass=$_POST["pass"];

    $filename=$_FILES['image']['name'];
    $sql=" INSERT INTO `user` (`fname`, `lname`, `email`, `pass`, `user_image`)
     VALUES ('$fname', '$lname', '$email', '$pass', '$filename')";
    $result=mysqli_query($con,$sql);
    echo "done";
    if($result)
    {
        header("location: view.php");
    }
    else{
        echo"Record is not inserted..";

    }
}
?>