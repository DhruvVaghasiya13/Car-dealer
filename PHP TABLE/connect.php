<?php
    $con=mysqli_connect("localhost","root","","mytest");
    if(empty($con))
    {
        die("connection Failed:".mysqli_connect_error());
    } 
    else
    {
        echo "Connection Successfully";
    }
?>