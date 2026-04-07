<?php

session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== "user") {
    header("Location: admin.php");
    exit();

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>welcome, <?php echo $_SESSION['username']; ?></h2>
    <button class="logoutbtn"><a href="logout.php">log out</a></button>
</body>
<style>
    .logoutbtn {
        background-color: #f41d1dff;
        padding: 8px;
        width: 6%;
        outline: none;
        border: none;
        color: wheat;
        cursor: pointer;
    }

    a {
        text-decoration: none;
        color: white;
        text-transform: uppercase
    }
</style>

</html>