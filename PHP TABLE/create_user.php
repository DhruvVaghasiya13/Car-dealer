<?php
    require_once("connect.php");

   
    $user = "CREATE TABLE IF NOT EXISTS `user` ( 
        `Userid` INT AUTO_INCREMENT PRIMARY KEY,
         `fname` VARCHAR(30) NOT NULL ,
          `lname` VARCHAR(30) NOT NULL , 
          `email` VARCHAR(20) NOT NULL , 
          `pass` VARCHAR(20) NOT NULL , 
          `user_image` VARCHAR(50) NOT NULL 
         
           
        )";
      //  CREATE TABLE `mytest`.`user` ( `Userid` INT(6) NOT NULL , `FirstName` VARCHAR(30) NOT NULL , `LastName` VARCHAR(30) NOT NULL , `MotherName` VARCHAR(

    if ( $con->query($user)===true) {
      echo "table create successfully";  
    }
    else{
        echo "error creating database".$con->error;
    }
    $con->close();
    ?>