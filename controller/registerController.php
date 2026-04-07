<?php
session_start();
include '../config/db.php'; # importante ulit


if (isset($_POST['register'])) {
    $username = htmlspecialchars($_POST['registerUsername']);
    $password = htmlspecialchars($_POST['registerPassword']);
    $_SESSION['username'] = $username;

    $check_sql = "SELECT * FROM user WHERE username=?"; # sql syntax for SELECT
    $check_stmt = $conn->prepare($check_sql); # prepare the sql statement
    $check_stmt->bind_param("s", $username); # bind the parameters to the SQL statement
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo '<script>alert("Username already exists. Please choose a different username.");
        window.location.href="../register.php";
        </script>';
        exit();
    }

    // Hash the password before storing it in
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); # always hash a password inserted to our database

    // Insert user data into
    $sql = "INSERT INTO user (username, password) VALUES (?, ?)"; # naginsert naman tayo ng data dito
    $stmt = $conn->prepare($sql); # prepare the sql statement
    $stmt->bind_param("ss", $username, $hashed_password); # bind the parameters to the SQL statement
    $stmt->execute();


    if ($stmt->affected_rows === 1) {
        echo '<script>alert("New record created successfully");
        window.location.href="../login.php";
        </script>';
    } else {
        echo '<script>alert("failed to insert data");
        </script>';
    }
}

?>