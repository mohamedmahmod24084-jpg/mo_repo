<?php
require_once "../config/config.php";

$id = $_GET['id'] ?? null;

// Get the post to delete image
$stmt = $conn->prepare("SELECT image FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if ($post) {
    // Delete image from folder if exists
    if (!empty($post['image']) && file_exists('../uploads/' . $post['image'])) {
        unlink('../uploads/' . $post['image']);
    }

    // Delete from database
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: posts.php?success=deleted");
exit;