<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}

if (isset($_POST['update'])) {
    $post_id = $_POST['post_id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    // get old post first
    $checkSql = "SELECT * FROM posts WHERE id = ? AND user_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ii", $post_id, $user_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $post = $result->fetch_assoc();

    if (!$post) {
        die("Post not found or unauthorized.");
    }

    $imagePath = $post['image']; // keep old image by default

    // if new image uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $uploadDir = "../uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        $fileSize = $_FILES['image']['size'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($fileExt, $allowedExt)) {
            die("Invalid file type. Only jpg, jpeg, png, gif, and webp are allowed.");
        }

        if ($fileSize > 2 * 1024 * 1024) {
            die("File is too large. Maximum size is 2MB.");
        }

        $newFileName = uniqid() . "." . $fileExt;
        $destination = $uploadDir . $newFileName;

        if (move_uploaded_file($tmpName, $destination)) {
            // delete old image if exists
            if (!empty($post['image'])) {
                $oldImagePath = "../" . ltrim(str_replace("\\", "/", $post['image']), "./");
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $imagePath = "./uploads/" . $newFileName;
        } else {
            die("Failed to upload new image.");
        }
    }

    $updateSql = "UPDATE posts SET title = ?, content = ?, image = ? WHERE id = ? AND user_id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("sssii", $title, $content, $imagePath, $post_id, $user_id);

    if ($updateStmt->execute()) {
        header("Location: ../admin.php");
        exit();
    } else {
        echo "Failed to update post.";
    }
} else {
    echo "Invalid request.";
}
?>