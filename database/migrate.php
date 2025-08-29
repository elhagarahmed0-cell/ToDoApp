<?php
// connection on database
    include('config.php');
    $conn=mysqli_connect(DB_SERVER,DB_USER,DB_PASSWORD);
// check on connection
    if(!$conn){
        echo "connect error".mysqli_connect_error();
    }
// create database
    $sql="CREATE DATABASE IF NOT EXISTS todoapp";
    
// drop database
// $sql="DROP DATABASE todoapp";

    $result=mysqli_query($conn,$sql);
    
// show error on connect database
    echo mysqli_error($conn);
// close connect on database
    mysqli_close($conn);
// ................................   
// create tables  
    $conn=mysqli_connect(DB_SERVER,DB_USER,DB_PASSWORD,DB_NAME);
// check on connection
    if(!$conn){
        echo "connect error".mysqli_connect_error();
    }
// create database
    $sql="CREATE TABLE IF NOT EXISTS tasks(
        id int(11) PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL
        
    )";
    
// drop database
// $sql="DROP DATABASE todoapp";

    $result=mysqli_query($conn,$sql);
    
// show error on connect database
    echo mysqli_error($conn);
// close connect on database
    mysqli_close($conn);











echo "<pre>";
var_dump($conn);
?>