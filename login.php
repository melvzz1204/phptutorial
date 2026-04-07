<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <h2 class="title">Log in to your account</h2>
        <form action="./controller/loginController.php" method="POST" class="loginForm">
            <label for="">Username</label>
            <input type="text" name="username" required>
            <label for="">Password</label>
            <input type="password" name="password" required>
            <button type="submit" name="login" class="btnlogin">Log in</button>
            <a href="register.php">Create an account</a>
        </form>
    </div>
</body>
<style>
    body {
        font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
    }

    .container {
        background-color: #f1f1f1ff;
        width: 30%;
        height: auto;
        padding: 20px 0 60px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .loginForm {
        display: flex;
        flex-direction: column;
        width: 250px;
        gap: 15px;
    }

    .btnlogin {
        outline: none;
        border: none;
        background-color: #eb6e0fff;
        padding: 12px;
        color: white;
        cursor: pointer;
        margin-top: 24px;
    }

    input {
        width: 100%;
        height: 20px;
        outline: none;

    }

    .title {
        margin-bottom: 60px;
    }
</style>

</html>