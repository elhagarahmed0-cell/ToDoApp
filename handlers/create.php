<?php
session_start();
include("../database/config.php");
include("../core/validation.php");

// connect database  
$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
// check on connection
if (!$conn) {
    echo "connect error" . mysqli_connect_error();
}
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['title'])) {

    $title = htmlspecialchars(htmlentities($_POST['title']));
    $error = validateCreate($title);
    if (!empty($error)) {
        $_SESSION['errors'] = $error;
        header("location:../index.php");
        exit;
    }
        $sql = "INSERT INTO `tasks` (title) VALUES ('$title')";
        mysqli_query($conn, $sql);
        echo mysqli_affected_rows($conn);

        if (mysqli_affected_rows($conn) == 1) {
            $_SESSION['success'] = "task inserted successfully";
        };



    header("location:../index.php");
}