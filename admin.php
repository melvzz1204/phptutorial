<?php
session_start();
include './config/db.php';
include './helper/time.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== "admin" || !isset($_SESSION['user_id'])) {
    header("Location: user.php");
    exit();
}

// fetch posts of logged-in admin
$sql = "SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
</head>

<body>
    <h1>Welcome <?php echo htmlspecialchars($_SESSION['username']); ?> to your dashboard</h1>
    <button class="logoutbtn"><a href="logout.php">log out</a></button>

    <h2>Add Post</h2>
    <form action="./controller/adminPostController.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
        <input type="text" name="title" placeholder="Post Title" required><br><br>
        <textarea name="content" placeholder="Post Content" required></textarea><br><br>
        <input type="file" name="image" accept="image/*"><br><br>
        <button type="submit" name="submit">Add Post</button>
    </form>

    <hr>

    <h2>Your Posts</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($post = $result->fetch_assoc()): ?>
            <div class="post-card">
                <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                <?php echo timeAgo($post['created_at']); ?>
                <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

                <?php if (!empty($post['image'])): ?>
                    <img src="<?php echo htmlspecialchars($post['image']); ?>" width="200" alt="Post Image"><br><br>
                <?php endif; ?>
                <button><a href="editPost.php?id=<?php echo $post['id']; ?>">Edit</a></button>
                <form action="./controller/deletePost.php" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this post?');">
                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                    <button type="submit" name="delete" class="deletebtn">Delete Post</button>
                </form>
            </div>
            <hr>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No posts found.</p>
    <?php endif; ?>

</body>

<style>
    .logoutbtn {
        background-color: #f41d1dff;
        padding: 8px;
        width: 80px;
        outline: none;
        border: none;
        color: wheat;
        cursor: pointer;
    }

    .deletebtn {
        background-color: #d11a2a;
        color: white;
        padding: 8px 12px;
        border: none;
        cursor: pointer;
    }

    .post-card {
        margin: 20px 0;
        padding: 15px;
        border: 1px solid #ccc;
        width: 500px;
    }

    a {
        text-decoration: none;
        color: black;
        text-transform: uppercase;
    }
</style>

</html>