<?php
session_start();
include("../database/config.php");
include("../core/validation.php");

$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);

if (!$conn) {
    echo "connect error" . mysqli_connect_error();
}



if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['task_id'])) {
    $new_title=$_POST['title'];
    $task_id=$_POST['task_id'];
    $error=validateCreate($new_title);
    if(!empty($error)){
        $_SESSION['errors']=$error;
        header("location:../index.php");
        exit;
    }

    $sql = "SELECT * FROM `tasks` WHERE id ='$task_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_row($result);
    if (!$row) {
        $_SESSION['errors']="data not exists";
    }else{
    $sql="UPDATE `tasks` SET `title`='$new_title' WHERE id='$task_id'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_affected_rows($conn) == 1) {
        $_SESSION['success'] = "Data Updated Successfully";
    }
}

}

header("location:../index.php");
















?>