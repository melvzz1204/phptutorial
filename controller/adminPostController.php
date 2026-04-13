<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $imagePath = null;

    // Check for duplicate title
    $checkSql = "SELECT id FROM posts WHERE LOWER(title) = LOWER(?)";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $title);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
            alert('Post with this title already exists.');
            window.location.href='../admin.php';
        </script>";
        exit;
    }

    // Insert post first
    $sql = "INSERT INTO posts (user_id, title, content, image) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $user_id, $title, $content, $imagePath);
    if ($stmt->execute()) {
        $post_id = $conn->insert_id;

        $uploadDir = __DIR__ . '/../uploads/';


        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileSize = $_FILES['image']['size'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExtension, $allowedExtensions)) {

                if ($fileSize > 2 * 1024 * 1024) {
                    echo "<script>
                        alert('File is too large. Maximum size is 2MB.');
                        window.location.href='../admin.php';
                    </script>";
                    exit;
                }
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;

                $serverPath = $uploadDir . $newFileName;   // for moving file
                $dbPath = 'uploads/' . $newFileName;       // for database

                if (move_uploaded_file($fileTmpPath, $serverPath)) {
                    $updateStmt = $conn->prepare("UPDATE posts SET image = ? WHERE id = ?");
                    $updateStmt->bind_param("si", $dbPath, $post_id);
                    $updateStmt->execute();
                } else {
                    echo "<script>
                        alert('Error moving the uploaded file.');
                        window.location.href='../admin.php';
                    </script>";
                    exit;
                }
            } else {
                echo "<script>
                    alert('Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.');
                    window.location.href='../admin.php';
                </script>";
                exit;
            }
        }

        header("Location: ../admin.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>