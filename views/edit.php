<?php
    session_start();

    include("../database/config.php");
    // connect database
    $conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
    // check on connection
    if (!$conn) {
    $_SESSION['errors']= "connect error" . mysqli_connect_error();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <title>edit</title>
</head>

<body>
    <?php
        $task_id = $_GET['task_id'];
        $sql = "SELECT * FROM `tasks` WHERE id='$task_id'";
        $result=mysqli_query($conn, $sql);
        $row=mysqli_fetch_assoc($result);
    ?>
    <div class="col-8 mx-auto">
        <form action="../handlers/update.php" method="POST" class="form border p-2 my-5">
            <input type="hidden" name="task_id" value="<?=$row['id']?>">
            <input type="text" name="title" class="form-control my-3 border border-success" placeholder="update todo"
                value="<?=$row['title'];?>">
            <input type="submit" value="Update" class="form-control btn btn-primary my-3 " placeholder="update todo">
        </form>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="script.js"></script>
</body>

</html>