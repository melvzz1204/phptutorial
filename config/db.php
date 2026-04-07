<?php

$server = 'localhost';  # server for localhost
$username = 'root';     # laging root lang
$password = 'melvz';    # "";
$database = 'mydb';     # name ng ginawang database

$conn = mysqli_connect($server, $username, $password, $database); # connection sa database

if (mysqli_connect_errno()) {
    echo "connection failed:" . mysqli_connect_error();  # check connection if connected or not

} else {
    echo "connected";
}

?>