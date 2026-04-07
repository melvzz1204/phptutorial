<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <h2 class="title">Create your account</h2>
        <form action="./controller/registerController.php" method="POST" class="loginForm">
            <label for="registerUsername">Username</label>
            <input type="text" name="registerUsername" required>
            <label for="registerUsername">Password</label>
            <input type="password" name="registerPassword" required>
            <button type="submit" name="register" class="btnlogin">Sign up</button>
            <a href="login.php">Already have an account? Log in here</a>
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