<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

if (isset($_POST['delete']) && isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['user_id'];

    // optional: get image path first so it can also be deleted from folder
    $selectSql = "SELECT image FROM posts WHERE id = ? AND user_id = ?";
    $selectStmt = $conn->prepare($selectSql);
    $selectStmt->bind_param("ii", $post_id, $user_id);
    $selectStmt->execute();
    $result = $selectStmt->get_result();
    $post = $result->fetch_assoc();

    if ($post) {
        $deleteSql = "DELETE FROM posts WHERE id = ? AND user_id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("ii", $post_id, $user_id);
        $deleteStmt->execute();

        if ($deleteStmt->affected_rows > 0) {
            // delete image file if exists
            if (!empty($post['image']) && file_exists("../" . ltrim($post['image'], './'))) {
                unlink("../" . ltrim($post['image'], './'));
            }

            header("Location: ../admin.php");
            exit();
        } else {
            echo "Delete failed";
        }
    } else {
        echo "Post not found or you are not allowed to delete it";
    }
} else {
    echo "No post ID received";
}
?>