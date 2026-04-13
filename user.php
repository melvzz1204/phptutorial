<?php
include './config/db.php';
include './helper/time.php';
session_start();


// redirect if not user
if (!isset($_SESSION['username']) || $_SESSION['role'] !== "user") {
    header("Location: admin.php");
    exit();
}

// check login
if (!isset($_SESSION['user_id'])) {
    echo ("User not logged in");
}

// fetch only admin posts
$sql = "SELECT posts.*
        FROM posts
        JOIN user ON posts.user_id = user.user_id
        WHERE user.role = ?
        ORDER BY posts.created_at DESC";

$role = "admin";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $role);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
</head>

<body>
    <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
    <a href="logout.php" class="logoutbtn">log out</a>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($post = $result->fetch_assoc()): ?>
            <div>
                <h3><?php echo $post['title']; ?></h3>
                <?php echo timeAgo($post['created_at']); ?>
                <p><?php echo $post['content']; ?></p>
                <?php if (!empty($post['image'])): ?>
                    <img src="<?php echo $post['image']; ?>" width="200">
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No admin posts found.</p>
    <?php endif; ?>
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
        display: inline-block;
    }

    a {
        text-decoration: none;
        color: white;
        text-transform: uppercase;
    }
</style>

</html>