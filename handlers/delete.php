<?php
session_start();
include("../database/config.php");
$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);

if (!$conn) {
    echo "connect error" . mysqli_connect_error();
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['task_id'])) {
    $task_id = $_POST['task_id'];
    $sql = "DELETE FROM `tasks` WHERE id =' $task_id'";
    mysqli_query($conn,$sql);
    if(mysqli_affected_rows($conn)==1){
        $_SESSION['success']="data deleted successfully";
    }
    header("location:../index.php");
}