<?php
require_once "../config/config.php";

// Get Categories
$stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();

$id = $_GET['id'] ?? 0;

// Get the post
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    header("Location: posts.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $image = $post['image']; // الصورة القديمة

    // Upload new image if exists
    if (!empty($_FILES['image']['name'])) {
        $fileName = basename($_FILES['image']['name']);
        $tmpName = $_FILES['image']['tmp_name'];

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($extension, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
            $newFileName = uniqid() . '.' . $extension;

            if (move_uploaded_file($tmpName, '../uploads/' . $newFileName)) {
                // Delete old image if exists
                if (!empty($post['image']) && file_exists('../uploads/' . $post['image'])) {
                    unlink('../uploads/' . $post['image']);
                }
                $image = $newFileName;
            }
        }
    }

    // Update post
    $stmt = $conn->prepare("
        UPDATE posts 
        SET title = ?, content = ?, image = ?, category_id = ? 
        WHERE id = ?
    ");
    $stmt->execute([$title, $content, $image, $category_id, $id]);

    header("Location: posts.php?success=updated");
    exit;
}

require_once "../inc/header.php";
?>

<div class="container">
    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
            <h1 class="h2">
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Post
            </h1>
            <a href="posts.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Edit Post</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Post Title *</label>
                        <input type="text" name="title" class="form-control" 
                               value="<?= htmlspecialchars($post['title']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" 
                                    <?= $post['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Post Content *</label>
                        <textarea name="content" class="form-control" rows="7" required><?= htmlspecialchars($post['content']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Post Image</label>
                        <?php if (!empty($post['image'])): ?>
                            <div class="mb-2">
                                <img src="../uploads/<?= htmlspecialchars($post['image']) ?>" 
                                     alt="Current Image" class="img-thumbnail" style="width: 120px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-muted">Allowed: JPG, PNG, WEBP - Maximum 2MB (اتركه فاضي لو مش عايز تغير الصورة)</small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Post
                    </button>
                    <a href="posts.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once "../inc/footer.php"; ?>