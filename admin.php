<?php

session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== "admin") {
    echo header("Location: user.php");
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
    <h1>Welcome <?php echo $_SESSION['username']; ?> to your dashboard</h1>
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