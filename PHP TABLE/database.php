<?php
    require_once("connect.php");
    $sql="CREATE DATABASE IF NOT EXISTS mytest";
    if($con->query($sql)===true)
    {
        echo " <br>database is created";
    }
    else
    {
        echo " <br>database is not created";    
    }

?>