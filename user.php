<?php
include './config/db.php';
session_start();

date_default_timezone_set('Asia/Manila');

// redirect if not user
if (!isset($_SESSION['username']) || $_SESSION['role'] !== "user") {
    header("Location: admin.php");
    exit();
}

// check login
if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

// time ago function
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

// fetch only admin posts
$sql = "SELECT posts.*,
               user.username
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
    <title>User Feed</title>

    <link rel="stylesheet" href="assets/css/user.css">
</head>

<body>

    <div class="navbar">
        <h2>User Dashboard</h2>
        <div class="right">
            <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="logoutbtn">Log out</a>
        </div>
    </div>

    <div class="container">
        <h1 class="page-title">Latest Admin Posts</h1>
        <p class="subtitle">Stay updated with the newest announcements and posts from the admin.</p>

        <?php if ($result->num_rows > 0): ?>
            <div class="posts-grid">
                <?php while ($post = $result->fetch_assoc()): ?>
                    <div class="post-card">
                        <?php if (!empty($post['image'])): ?>
                            <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="Post Image" class="post-image">
                        <?php endif; ?>

                        <div class="post-body">
                            <div class="post-header">
                                <span class="author">Posted by: <?php echo htmlspecialchars($post['username']); ?></span>
                                <span class="post-time"><?php echo timeAgo($post['created_at']); ?></span>
                            </div>

                            <h3 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                            <p class="post-content"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-posts">
                <p>No admin posts found.</p>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>