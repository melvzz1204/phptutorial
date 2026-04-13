<?php
session_start();
include './config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("No post ID provided.");
}

$post_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM posts WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Post not found or you are not allowed to edit this post.");
}

$post = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
</head>

<body>

    <h1>Edit Post</h1>

    <form action="./controller/updatePost.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">

        <label>Title</label><br>
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required><br><br>

        <label>Content</label><br>
        <textarea name="content" rows="6" cols="50"
            required><?php echo htmlspecialchars($post['content']); ?></textarea><br><br>

        <?php if (!empty($post['image'])): ?>
            <p>Current Image:</p>
            <img src="<?php echo htmlspecialchars($post['image']); ?>" width="200" alt="Post Image"><br><br>
        <?php endif; ?>

        <label>Change Image (optional)</label><br>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit" name="update">Update Post</button>
        <a href="admin.php">Cancel</a>
    </form>

</body>

</html>