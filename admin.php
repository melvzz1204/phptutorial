<?php
session_start();
include './config/db.php';

date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['username']) || $_SESSION['role'] !== "admin" || !isset($_SESSION['user_id'])) {
    header("Location: user.php");
    exit();
}

function timeAgo($datetime)
{
    $timestamp = strtotime($datetime);

    if (!$timestamp) {
        return "Unknown time";
    }

    $diff = time() - $timestamp;

    if ($diff < 60) {
        return "Just now";
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return $minutes . " minute" . ($minutes > 1 ? "s" : "") . " ago";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . " day" . ($days > 1 ? "s" : "") . " ago";
    } elseif ($diff < 2592000) {
        $weeks = floor($diff / 604800);
        return $weeks . " week" . ($weeks > 1 ? "s" : "") . " ago";
    } elseif ($diff < 31536000) {
        $months = floor($diff / 2592000);
        return $months . " month" . ($months > 1 ? "s" : "") . " ago";
    } else {
        $years = floor($diff / 31536000);
        return $years . " year" . ($years > 1 ? "s" : "") . " ago";
    }
}

// fetch admin's own posts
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
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>

<body>

    <div class="navbar">
        <h2>Admin Dashboard</h2>
        <div class="right">
            <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="logoutbtn">Log out</a>
        </div>
    </div>

    <div class="container">
        <h1 class="page-title">Manage Your Posts</h1>
        <p class="subtitle">Create announcements, upload images, and manage your published content.</p>

        <div class="layout">

            <div class="form-card">
                <h3>Create Post</h3>
                <p>Add a new post for users to see on their dashboard.</p>

                <form action="./controller/adminPostController.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

                    <div class="form-group">
                        <label for="title">Post Title</label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="Enter post title"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="content">Post Content</label>
                        <textarea id="content" name="content" class="form-control" placeholder="Write your post here..."
                            required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">Upload Image</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" name="submit" class="btn-primary">Add Post</button>
                </form>
            </div>

            <div class="posts-section">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($post = $result->fetch_assoc()): ?>
                        <div class="post-card">
                            <?php if (!empty($post['image'])): ?>
                                <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="Post Image" class="post-image">
                            <?php endif; ?>

                            <div class="post-body">
                                <div class="post-top">
                                    <span class="post-time"><?php echo timeAgo($post['created_at']); ?></span>
                                </div>

                                <h3 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                                <p class="post-content"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

                                <div class="actions">
                                    <a href="editPost.php?id=<?php echo $post['id']; ?>" class="edit-link">Edit</a>

                                    <form action="./controller/deletePost.php" method="POST" class="delete-form"
                                        onsubmit="return confirm('Are you sure you want to delete this post?');">
                                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                        <button type="submit" name="delete" class="deletebtn">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-posts">
                        <p>No posts found yet. Create your first post.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</body>

</html>