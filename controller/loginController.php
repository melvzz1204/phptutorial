<?php
include '../config/db.php'; # importante kelangan i-include ung database
session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username= ?"; # sql syntax for SELECT
    $stmt = $conn->prepare($sql); # prepare the sql statement
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();


    // check user + password
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['user_id'];


        if ($user['role'] === "admin") {
            header("Location: ../admin.php");
        } else {
            header("Location: ../user.php");
        }
        exit();
    } else {
        echo '<script>alert("Invalid username or password");
         window.location.href="../login.php";</script>';
    }
}
?>